<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AllergeenModel extends Model
{
    public function sp_GetAllAllergenen()
    {
        try {
            return DB::select('CALL SP_GetAllAllergenen');
        } catch (\Exception $e) {
            return [];
        }
    }

    public function sp_CreateAllergeen($naam, $omschrijving)
    {
        return DB::select('CALL sp_CreateAllergeen(:p_naam, :p_omschrijving)', [
            'p_naam' => $naam,
            'p_omschrijving' => $omschrijving,
        ]);
    }

    public function sp_DeleteAllergeen($id)
    {
        $result = DB::selectOne('CALL sp_DeleteAllergeen(:id)', [
            'id' => $id
        ]);

        return $result->affected;
    }

    public function sp_GetAllergeenById($id)
    {
        return DB::selectOne(
            'CALL sp_GetAllergeenById(:id)',
            ['id' => $id]
        );
    }

    public function sp_UpdateAllergeen($id, $naam, $description)
    {
        $row = DB::selectOne(
            'CALL sp_UpdateAllergeen(:id, :naam, :description)',
            [
                'id' => $id,
                'naam' => $naam,
                'description' => $description,
            ]
        );

        return $row->affected ?? 0;
    }
}
