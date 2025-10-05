<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Kreait\Firebase\Contract\Auth;
use Kreait\Firebase\Contract\Database;
use Google\Cloud\Firestore\CollectionReference;

class FirebaseController extends Controller
{
    // Verifica un Firebase ID Token (Authorization: Bearer <token> o en body "token")
    public function verify(Request $request, Auth $auth): JsonResponse
    {
        $token = $request->bearerToken() ?? $request->input('token');
        if (!$token) {
            return response()->json([
                'error' => 'Token requerido',
            ], 400);
        }

        try {
            $verified = $auth->verifyIdToken($token);
            $uid = $verified->claims()->get('sub');
            return response()->json([
                'uid' => $uid,
                'claims' => $verified->claims()->all(),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'Token inválido',
                'message' => $e->getMessage(),
            ], 401);
        }
    }

    // Lee datos desde Realtime Database en la ruta dada
    public function dbGet(Database $db, string $path): JsonResponse
    {
        $value = $db->getReference($path)->getValue();
        return response()->json($value ?? []);
    }

    // Inserta (push) datos en Realtime Database en la ruta dada
    public function dbPush(Request $request, Database $db, string $path): JsonResponse
    {
        $data = $request->all();
        $newRef = $db->getReference($path)->push($data);
        return response()->json([
            'key' => $newRef->getKey(),
            'data' => $data,
        ], 201);
    }

    // ---------- Firestore ----------

    // Lista documentos de una colección (con límite opcional)
    public function fsList(Request $request, string $collection): JsonResponse
    {
        /** @var \Google\Cloud\Firestore\FirestoreClient $fs */
        $fs = app('firebase.firestore');
        $limit = (int) ($request->query('limit') ?? 25);

        /** @var CollectionReference $col */
        $col = $fs->collection($collection);
        $documents = $col->limit($limit)->documents();

        $items = [];
        foreach ($documents as $doc) {
            $items[] = [
                'id' => $doc->id(),
                'data' => $doc->data(),
            ];
        }

        return response()->json(['items' => $items]);
    }

    // Obtiene un documento específico
    public function fsGet(string $collection, string $doc): JsonResponse
    {
        /** @var \Google\Cloud\Firestore\FirestoreClient $fs */
        $fs = app('firebase.firestore');
        $snapshot = $fs->collection($collection)->document($doc)->snapshot();
        if (!$snapshot->exists()) {
            return response()->json(['error' => 'Documento no encontrado'], 404);
        }
        return response()->json(['id' => $doc, 'data' => $snapshot->data()]);
    }

    // Crea un documento con ID automático en una colección
    public function fsAdd(Request $request, string $collection): JsonResponse
    {
        /** @var \Google\Cloud\Firestore\FirestoreClient $fs */
        $fs = app('firebase.firestore');
        $data = $request->all();
        $ref = $fs->collection($collection)->add($data);
        return response()->json(['id' => $ref->id(), 'data' => $data], 201);
    }

    // Establece/actualiza un documento por ID (merge=true para actualizar campos)
    public function fsSet(Request $request, string $collection, string $doc): JsonResponse
    {
        /** @var \Google\Cloud\Firestore\FirestoreClient $fs */
        $fs = app('firebase.firestore');
        $data = $request->all();
        $fs->collection($collection)->document($doc)->set($data, ['merge' => true]);
        return response()->json(['id' => $doc, 'data' => $data]);
    }
}