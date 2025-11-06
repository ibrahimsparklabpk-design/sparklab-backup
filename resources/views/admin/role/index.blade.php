@extends('admin.layout.master')

@section('main-title')
    Role-index
@endsection

@section('main-content')
<div class="content">
    <!-- PAGE TITLE -->
    <div class="page-title">
        <h2>Manage Roles</h2>
    </div>

    <!-- ACTION BUTTONS -->
    <div class="mb-3 row">
        <div class="col-md-12"  style="margin-left: 1rem">
            <a href="{{ route('role.create') }}" class="btn btn-primary tip" title="Create">
                <i class="fa fa-plus"></i>
            </a>
        </div>
    </div>

    <!-- ROLE TABLE -->
    <div class="col-md-12">
        <div class="grid simple">
            <div class="grid-body no-border">
                <br>
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th style="width:5%">ID</th>
                            <th style="width:70%">Name</th>
                            <th style="width:25%">Manage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($roles as $role)
                             <tr>
                            <td>{{ $role->id }}</td>
                            <td>{{ $role->name }}</td>
                            <td style="display: flex; gap: 8px;">
                                <a href="{{ route('role.edit' , $role->id) }}" class="label label-info">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <form action="#" method="post">
                                    <button class="label label-important">
                                        <i class="fa fa-trash-o"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                      
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
