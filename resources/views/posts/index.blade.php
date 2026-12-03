@extends('plantillas.base')
@section('titulo')
    posts
@endsection
@section('cabecera')
    Mis Posts
@endsection
@section('contenido')
@section('titulo', 'Listado de Posts')
@section('cabecera', 'Gestión de Posts')

@section('contenido')

    <div class="flex justify-start mb-4">
        <a href="#" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow">
            <i class="fa-solid fa-plus mr-2"></i>Crear Post
        </a>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow-lg">

        <table class="w-full text-sm text-left text-gray-600">

            <thead class="text-xs uppercase bg-blue-600 text-white">
                <tr>
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Título</th>
                    <th class="px-6 py-3">Contenido</th>
                    <th class="px-6 py-3">Creado</th>
                    <th class="px-6 py-3">Actualizado</th>
                    <th class="px-6 py-3 text-center">Acciones</th>
                </tr>
            </thead>

            <tbody>

                <!-- Fila de ejemplo -->
                <tr class="bg-white border-b hover:bg-blue-50">

                    <td class="px-6 py-4 font-bold text-gray-800">
                        1
                    </td>

                    <td class="px-6 py-4 font-semibold text-gray-900">
                        Mi primer post
                    </td>

                    <td class="px-6 py-4">
                        Este es el contenido de ejemplo de mi primer post.
                    </td>

                    <td class="px-6 py-4">
                        03/12/2026
                    </td>

                    <td class="px-6 py-4">
                        03/12/2026
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex justify-center gap-2">

                            <!-- Botón editar -->
                            <a href="#" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg"
                                title="Editar">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>

                            <!-- Botón borrar -->
                            <a href="#" class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg"
                                title="Borrar">
                                <i class="fa-solid fa-trash"></i>
                            </a>

                        </div>
                    </td>

                </tr>

            </tbody>

        </table>

    </div>
@endsection
@section('alertas')
@endsection
