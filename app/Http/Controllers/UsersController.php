<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class UsersController extends Controller
{
    protected function firestore()
    {
        /** @var \Google\Cloud\Firestore\FirestoreClient $fs */
        return app('firebase.firestore');
    }

    // Lista usuarios: GET /api/users?limit=25
    public function index(Request $request): JsonResponse
    {
        $fs = $this->firestore();
        $limit = (int) ($request->query('limit') ?? 25);
        $col = $fs->collection('users');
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

    // Obtiene un usuario: GET /api/users/{id}
    public function show(string $id): JsonResponse
    {
        $fs = $this->firestore();
        $snapshot = $fs->collection('users')->document($id)->snapshot();
        if (!$snapshot->exists()) {
            return response()->json(['error' => 'Usuario no encontrado'], 404);
        }
        return response()->json(['id' => $id, 'data' => $snapshot->data()]);
    }

    // Crea usuario (ID auto o provisto): POST /api/users
    public function store(Request $request): JsonResponse
    {
        $fs = $this->firestore();
        $data = $request->all();
        $data['created_at'] = $data['created_at'] ?? now()->toIso8601String();
        $data['updated_at'] = $data['updated_at'] ?? $data['created_at'];

        $col = $fs->collection('users');
        $id = (string) ($request->input('id') ?? '');
        if ($id !== '') {
            $col->document($id)->set($data);
            return response()->json(['id' => $id, 'data' => $data], 201);
        }

        $ref = $col->add($data);
        return response()->json(['id' => $ref->id(), 'data' => $data], 201);
    }

    // Actualiza usuario: PUT /api/users/{id}
    public function update(Request $request, string $id): JsonResponse
    {
        $fs = $this->firestore();
        $data = $request->all();
        $data['updated_at'] = now()->toIso8601String();
        $fs->collection('users')->document($id)->set($data, ['merge' => true]);
        return response()->json(['id' => $id, 'data' => $data]);
    }

    // Elimina usuario: DELETE /api/users/{id}
    public function destroy(string $id): JsonResponse
    {
        $fs = $this->firestore();
        $fs->collection('users')->document($id)->delete();
        return response()->json(['id' => $id, 'deleted' => true]);
    }
}