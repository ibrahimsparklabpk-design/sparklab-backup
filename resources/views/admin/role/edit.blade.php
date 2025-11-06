@extends('admin.layout.master')

@section("main-title")
     Role Create
@endsection

@section("main-content")
<div class="content">
    <!-- PAGE TITLE -->
    <div class="page-title">
        <h2>Add Role</h2>
    </div>

    <div class="col-md-12">
        <div class="grid simple">
            <div class="grid-body no-border">
                <form action="{{ route('role.update' , $role->id) }}" method="post">
                    @csrf
                    @method("put")
                    <!-- Role Name -->
                    <div class="mb-3 row form-row">
                        <div class="col-md-12">
                            <label for="role_name" class="form-label">Role Name</label>
                            <input type="text" name="name" id="role_name"
                                   class="form-control"
                                   placeholder="Enter Role Name" value="{{ $role->name }}">
                        </div>
                    </div>

                    <!-- Permissions Table -->
                    <h4 class="mt-4 mb-3">Assign Permissions</h4>
                    <div class="table-responsive">
                        <table class="table text-center table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Module Name</th>
                                    <th>PView</th>
                                    <th>PCreate</th>
                                    <th>PEdit</th>
                                    <th>PDelete</th>
                                </tr>
                            </thead>
                            <tbody>
                               @foreach ($modules as $module)

                               @php
                                  $perm = $permissions->get($module->id);
                               @endphp
                                    <tr>
                                    <td class="text-start">{{ $module->name }}</td>
                                    <td><input type="checkbox" name="permissions[{{ $module->id }}][pview]" {{ isset($perm) && $perm->pview ? 'checked' : '' }} ></td>
                                    <td><input type="checkbox" name="permissions[{{ $module->id }}][pcreate]" {{ isset($perm) && $perm->pcreate ? 'checked' : '' }}></td>
                                    <td><input type="checkbox" name="permissions[{{ $module->id }}][pedit]" {{ isset($perm) && $perm->pedit ? 'checked' : '' }}></td>
                                    <td><input type="checkbox" name="permissions[{{ $module->id }}][pdelete]" {{ isset($perm) && $perm->pdelete ? 'checked' : '' }}></td>
                                </tr>
                               @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Actions -->
                    <div class="mt-3 form-actions">
                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-save"></i> Save Role
                        </button>
                        <a href="{{ route('role.index') }}" class="btn btn-secondary">
                            <i class="fa fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
