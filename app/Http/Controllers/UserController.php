<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Exception;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $currentPage = $request->get('current_page') ?? 1;
        $regPerPage = 3;
        $skip = ($currentPage - 1) * $regPerPage;

        $users = User::skip($skip)->take($regPerPage)->orderBy('id')->get();

        return response()->json($users->toResourceCollection(), 200);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        //dd($request->validated()); -> Tipo um console.log
        $data = $request->validated();

        try {
            $user = new User();
            $user->fill($data);
            $user->password = Hash::make(123);
            $user->save();
            return response()->json($user->toResource(), 201);
        } catch (\Exception $ex) {
            return response()->json([
                'message' => 'Falha ao cadastrar usuário!'
            ], 400);
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $user = User::findOrFail($id);
            return response()->json($user->toResource(), 200);
        } catch (Exception $ex) {
            return response()->json([
                'message' => 'Falha ao buscar usuário!'
            ], 404);
        }

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, string $id)
    {
        $data = $request->validated();

        try {
            $user = User::findOrFail($id);
            $user->update($data);

            return response()->json($user->toResource(), 200);
        } catch (Exception $ex) {
            return response()->json([
                'message' => 'Falha ao atualizar usuário!'
            ], 400);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $removed = User::destroy($id);
            if (!$removed) {
                throw new Exception();
            }
            return response()->json(null, 204);
        } catch (Exception $ex) {
            return response()->json([
                'message' => 'Falha ao remover usuário!'
            ], 400);
        }
    }
}
