<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\permis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class permisController extends Controller
{
    /**
     * Mostra un llistat de tot el recurs
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return permis::get();
    }
    /**
     * Extrau totes les dades del permis entre dades determinades
     *
     * @return \Illuminate\Http\Response
     */
    public function get_data_index($any, $mes)
    {
        $ret = array();
        $els = permis::whereMonth('data', '=', date($mes))->whereYear('data', '=', date($any))->get();
        foreach ($els as $el) {
            $item = array("id" => $el->id, "name" => $el->user['name'], "data" => $el->data, "inici" => $el->inici, "fi" => $el->fi, "motiu" => $el->motiu);
            array_push($ret, $item);
        }
        return $ret;
    }

    /**
     * Guarda l'element creat.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (strtotime($request->inici) > strtotime($request->fi)) {
            abort(413, "Mmmm, estàs fent coses molt rares.");
        }

        $dat = new permis();
        $dat->data = $request->data;
        $dat->inici = $request->inici;
        $dat->fi = $request->fi;
        $dat->user_id = auth()->id();
        $dat->motiu = $request->motiu;
        $dat->arxiu = $request->arxiu ?? null;
        $dat->save();
        return $dat->toArray();
    }

    /**
     * Actualitza un permís existent (per exemple, per adjuntar el justificant posteriorment).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $dat = permis::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $inici = $request->has('inici') ? $request->inici : $dat->inici;
        $fi = $request->has('fi') ? $request->fi : $dat->fi;

        if ($inici && $fi && strtotime($inici) > strtotime($fi)) {
            abort(413, "Mmmm, estàs fent coses molt rares.");
        }

        if ($request->has('motiu')) {
            $dat->motiu = $request->motiu;
        }
        if ($request->has('inici')) {
            $dat->inici = $request->inici;
        }
        if ($request->has('fi')) {
            $dat->fi = $request->fi;
        }
        if ($request->exists('arxiu')) {
            $dat->arxiu = $request->arxiu ?: null;
        }

        $dat->save();
        return $dat->toArray();
    }

    /**
     * Mostra l'element del curs entre dos dades donades pel request
     *
     * @param  \App\Models\permis  $permis
     * @return \Illuminate\Http\Response
     */
    public function permis_desde(Request $request)
    {
        $per = permis::where('user_id', '=', $request->id)
            ->whereBetween('data', [$request->desde, $request->fins])
            ->get();

        $ret = array();
        foreach ($per as $el) {
            $item = array(
                "id" => $el->id,
                "name" => $el->user['name'] ?? '',
                "data" => $el->data,
                "inici" => $el->inici,
                "fi" => $el->fi,
                "motiu" => $el->motiu,
                "arxiu" => $el->arxiu,
            );
            array_push($ret, $item);
        }
        return $ret;
    }

    /**
     * Busca tots els permisos del sistema que no tinguen l'arxiu pujat
     *
     * @param  \App\Models\permis  $permis
     * @return \Illuminate\Http\Response
     */
    public function permis_sense_arxiu(Request $request)
    {
        $per = permis::whereNull('arxiu')->get();

        $ret = array();
        foreach ($per as $el) {
            $item = array(
                "id" => $el->id,
                "name" => $el->user['name'] ?? '',
                "data" => $el->data,
                "inici" => $el->inici,
                "fi" => $el->fi,
                "motiu" => $el->motiu,
                "arxiu" => $el->arxiu,
            );
            array_push($ret, $item);
        }
        return $ret;
    }
    /**
     * Elimina l'element  del recurs de la base de dades
     *
     * @param  \App\Models\permis  $permis
     * @return \Illuminate\Http\Response
     */
    public function destroy($permis)
    {
        //
        permis::find($permis)->delete();
    }
    /**
     * Puja l'arxiu del permís
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function upload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'arxiu' => 'required|mimes:pdf|max:10240'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'El archivo debe ser PDF y menor a 10MB'], 422);
        }

        // storePublicly guarda en storage/app/arxius/ sin prefijo private/
        $path = $request->file('arxiu')->storePublicly('arxius');

        // Normalizar path: reemplazar barras invertidas de Windows por barras normales
        $path = str_replace('\\', '/', $path);

        // Devolver solo el path del archivo, no un objeto JSON
        return response($path, 200)->header('Content-Type', 'text/plain');
    }

    /**
     * Descarrega l'arxiu demanat
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function download(Request $request)
    {
        // Obtener el parámetro arxiu (puede venir como string JSON o path directo)
        $arxiu = $request->input('arxiu');

        // Si es un string JSON, extraer el path
        if (is_string($arxiu) && str_starts_with(trim($arxiu), '{')) {
            $decoded = json_decode($arxiu, true);
            if (json_last_error() === JSON_ERROR_NONE && isset($decoded['path'])) {
                $arxiu = $decoded['path'];
            }
        }

        if (!is_string($arxiu) || trim($arxiu) === '') {
            abort(400, 'Parámetro arxiu inválido.');
        }

        // Normalizar path: reemplazar barras invertidas de Windows por barras normales
        $arxiu = ltrim(str_replace('\\', '/', trim($arxiu)), '/');

        // Evitar path traversal
        if (str_contains($arxiu, '..')) {
            abort(400, 'Ruta de archivo inválida.');
        }

        $candidates = [
            storage_path('app/private/' . $arxiu),
            storage_path('app/' . $arxiu),
            storage_path('app/public/' . $arxiu),
        ];

        $fullPath = null;
        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                $fullPath = $candidate;
                break;
            }
        }

        if ($fullPath === null) {
            abort(404, 'Archivo no encontrado: ' . $arxiu . ' (buscado en: ' . implode(', ', $candidates) . ')');
        }

        return response()->download($fullPath, 'permis.pdf', [
            'Content-Type' => 'application/pdf',
        ]);
    }

    public function permisllarg(Request $request)
    {
        $vac = new VacancesOficialsController();
        $dates_laborals = $vac->getWorkingDays($request->dia_inici, $request->dia_fi);

        foreach ($dates_laborals as $key => $value) {
            # code...
            $exist = permis::where('user_id', '=', auth()->id())->where('data', '=', $value)->count();
            if ($exist > 0) {
                abort(413, "En la data " . $value . " ja tens un permís. Revisa les dates.");
            }
        }
        foreach ($dates_laborals as $key => $value) {
            # code...
            $dat = new permis();
            $dat->data = $value;
            $dat->inici = "08:30:00";
            $dat->fi = "14:30:00";
            $dat->user_id = auth()->id();
            $dat->motiu = $request->motiu;
            $dat->arxiu = $request->arxiu;
            $dat->save();
            if ($this->getWeekday($value) == auth()->user()->dia_guardia) {
                $dat2 = new permis();
                $dat2->data = $value;
                $dat2->inici = "16:00:00";
                $dat2->fi = "20:00:00";
                $dat2->user_id = auth()->id();
                $dat2->motiu = $request->motiu;
                $dat2->arxiu = $request->arxiu;
                $dat2->save();
            }
        }
        return 1;
    }

    public function getWeekday($date)
    {
        return date('w', strtotime($date));
    }
}
