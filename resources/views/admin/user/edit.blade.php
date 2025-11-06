@extends("admin.layout.master")

@section('main-title')
Edit User
@endsection

@section('main-content')
<div class="content">
    <!-- BEGIN PAGE TITLE -->
    <div class="page-title">
        <h2>Edit Member</h2>
    </div>
    <!-- END PAGE TITLE -->

    <!-- BEGIN PLACE PAGE CONTENT HERE -->
    <div class="col-md-14">
        <div class="grid simple">
            <div class="grid-body no-border">
                <form action="{{ route('user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-12">
                            <div class="grid simple">
                                <div class="grid-title no-border">
                                    &nbsp;
                                </div>
                                <div class="grid-body no-border">
                                    <div class="row column-seperation">
                                        <div class="col-md-6">
                                            <h4>Basic Information</h4>            
                                            <div class="row form-row">
                                                <div class="col-md-12">
                                                    <input name="fullname" id="fullname" type="text" 
                                                           class="form-control @error('fullname') is-invalid @enderror" 
                                                           placeholder="Fullname" 
                                                           value="{{ $user->fullname }}">
                                                    @error('fullname')
                                                    <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="row form-row">
                                                <div class="col-md-12">
                                                    <input name="email" id="email" type="email" 
                                                           class="form-control " 
                                                           placeholder="Email" 
                                                           value="{{ $user->email }}">
                                                </div>
                                            </div>

                                            <div class="row form-row">
                                            <div class="col-md-12">
                                                <select name="role_id" id="role_id" 
                                                        class="form-control @error('role_id') is-invalid @enderror">
                                                    <option value="">Select Role</option>
                                                @foreach ($roles as $role)                                                
                                                  <option value="{{ $role->id }}" {{ ($user->role_id == $role->id) ? 'selected' : '' }}> {{ $role->name }} </option>
                                                @endforeach
                                                </select>
                                                @error('role_id')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        </div>

                                        <div class="col-md-6">
                                            <h4>Information</h4>
                                            <div class="row form-row">
                                                <div class="col-md-12">
                                                    <input type="file" name="user_image" id="file" class="form-control">
                                                    @error('user_image')
                                                    <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                             <div class="row form-row">
                                            <div class="col-md-12" style="margin-block: 2rem">
                                                <textarea id="blogDescription" name="description"
                                                          class="form-control @error('description') is-invalid @enderror"
                                                          placeholder="Enter event description...">{{ $user->description }}</textarea>
                                                @error('description')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-actions">
                                <button class="btn btn-danger btn-cons" type="submit"><i class="fa fa-save"></i> Update</button>
                                <a href="{{ route('user.index') }}" class="btn btn-primary btn-cons" type="button"><i class="fa fa-times"></i> Cancel</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- END PLACE PAGE CONTENT HERE -->
</div>
@endsection
