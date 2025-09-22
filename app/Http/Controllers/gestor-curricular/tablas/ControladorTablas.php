<?php

namespace App\Http\Controllers\GestorCurricular\Tablas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ControladorTablas extends Controller
{
    /**
     * Display a listing of all tables in the database
     */
    public function index()
    {
        // Get all table names from the database
        $tables = DB::select("SHOW TABLES");
        $tableNames = [];

        // Extract table names (this works for MySQL)
        foreach ($tables as $table) {
            $tableNames[] = array_values((array)$table)[0];
        }

        return view('gestor-curricular.tablas.index', compact('tableNames'));
    }

    /**
     * Show the structure and data of a specific table
     */
    public function show($tableName)
    {
        // Check if table exists
        if (!Schema::hasTable($tableName)) {
            return redirect()->route('tablas.index')->with('error', 'Tabla no encontrada');
        }

        // Get table structure
        $columns = Schema::getColumnListing($tableName);

        // Get table data with pagination
        $data = DB::table($tableName)->paginate(20);

        // Get total records count
        $totalRecords = DB::table($tableName)->count();

        return view('gestor-curricular.tablas.show', compact('tableName', 'columns', 'data', 'totalRecords'));
    }

    /**
     * Show form to create a new record in the specified table
     */
    public function create($tableName)
    {
        if (!Schema::hasTable($tableName)) {
            return redirect()->route('tablas.index')->with('error', 'Tabla no encontrada');
        }

        $columns = Schema::getColumnListing($tableName);

        return view('gestor-curricular.tablas.create', compact('tableName', 'columns'));
    }

    /**
     * Store a new record in the specified table
     */
    public function store(Request $request, $tableName)
    {
        if (!Schema::hasTable($tableName)) {
            return redirect()->route('tablas.index')->with('error', 'Tabla no encontrada');
        }

        $columns = Schema::getColumnListing($tableName);

        // Create validation rules (basic validation)
        $rules = [];
        foreach ($columns as $column) {
            if (in_array($column, ['id', 'created_at', 'updated_at'])) {
                continue;
            }
            $rules[$column] = 'nullable|string|max:255';
        }

        $validatedData = $request->validate($rules);

        try {
            DB::table($tableName)->insert($validatedData);
            return redirect()->route('tablas.show', $tableName)->with('success', 'Registro creado exitosamente');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Error al crear el registro: ' . $e->getMessage());
        }
    }

    /**
     * Show form to edit a specific record
     */
    public function edit($tableName, $id)
    {
        if (!Schema::hasTable($tableName)) {
            return redirect()->route('tablas.index')->with('error', 'Tabla no encontrada');
        }

        $columns = Schema::getColumnListing($tableName);

        // Try to find the record by ID (assuming 'id' is the primary key)
        $record = DB::table($tableName)->where('id', $id)->first();

        if (!$record) {
            return redirect()->route('tablas.show', $tableName)->with('error', 'Registro no encontrado');
        }

        return view('gestor-curricular.tablas.edit', compact('tableName', 'columns', 'record', 'id'));
    }

    /**
     * Update a specific record in the table
     */
    public function update(Request $request, $tableName, $id)
    {
        if (!Schema::hasTable($tableName)) {
            return redirect()->route('tablas.index')->with('error', 'Tabla no encontrada');
        }

        $columns = Schema::getColumnListing($tableName);

        // Create validation rules
        $rules = [];
        foreach ($columns as $column) {
            if (in_array($column, ['id', 'created_at', 'updated_at'])) {
                continue;
            }
            $rules[$column] = 'nullable|string|max:255';
        }

        $validatedData = $request->validate($rules);

        try {
            DB::table($tableName)->where('id', $id)->update($validatedData);
            return redirect()->route('tablas.show', $tableName)->with('success', 'Registro actualizado exitosamente');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Error al actualizar el registro: ' . $e->getMessage());
        }
    }

    /**
     * Delete a specific record from the table
     */
    public function destroy($tableName, $id)
    {
        if (!Schema::hasTable($tableName)) {
            return redirect()->route('tablas.index')->with('error', 'Tabla no encontrada');
        }

        try {
            DB::table($tableName)->where('id', $id)->delete();
            return redirect()->route('tablas.show', $tableName)->with('success', 'Registro eliminado exitosamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar el registro: ' . $e->getMessage());
        }
    }

    /**
     * Search records in a specific table
     */
    public function search(Request $request, $tableName)
    {
        if (!Schema::hasTable($tableName)) {
            return redirect()->route('tablas.index')->with('error', 'Tabla no encontrada');
        }

        $searchTerm = $request->get('search');
        $columns = Schema::getColumnListing($tableName);

        if ($searchTerm) {
            $query = DB::table($tableName);
            $query->where(function($q) use ($columns, $searchTerm) {
                foreach ($columns as $column) {
                    $q->orWhere($column, 'LIKE', '%' . $searchTerm . '%');
                }
            });
            $data = $query->paginate(20);
        } else {
            $data = DB::table($tableName)->paginate(20);
        }

        $totalRecords = DB::table($tableName)->count();

        return view('gestor-curricular.tablas.show', compact('tableName', 'columns', 'data', 'totalRecords', 'searchTerm'));
    }

    /**
     * Export table data to CSV
     */
    public function export($tableName)
    {
        if (!Schema::hasTable($tableName)) {
            return redirect()->route('tablas.index')->with('error', 'Tabla no encontrada');
        }

        $data = DB::table($tableName)->get();
        $columns = Schema::getColumnListing($tableName);

        $filename = $tableName . '_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=' . $filename,
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($data, $columns) {
            $file = fopen('php://output', 'w');

            // Add headers
            fputcsv($file, $columns);

            // Add data
            foreach ($data as $row) {
                fputcsv($file, (array) $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
