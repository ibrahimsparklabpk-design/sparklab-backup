@extends('admin.layout.master')

@section('main-title')
    user-index
@endsection

@section('main-content')
<div class="content">
    <!-- PAGE TITLE -->
    <div class="page-title">
        <h2>Manage user</h2>
    </div>

    <!-- ACTION BUTTONS -->
    <div class="mb-3 row">
        <div class="col-md-12">
            <a href="#" id="activeAll" class="btn btn-primary tip" title="Active Selected"><i class="fa fa-eye"></i></a>
            <a href="#" id="deactiveAll" class="btn btn-primary tip" title="Deactive Selected"><i class="fa fa-eye-slash"></i></a>
            <a href="#" id="deleteAll" class="btn btn-primary tip" title="Delete Selected"><i class="fa fa-trash"></i></a>
            <a href="{{ route('user.create') }}" class="btn btn-primary tip" title="Create"><i class="fa fa-plus"></i></a>
        </div>
    </div>

    <!-- BLOG TABLE -->
    <div class="col-md-14">
        <div class="grid simple">
            <div class="grid-body no-border">
                <br>
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th style="width:1%">
                                <div class="checkbox check-default">
                                    <input id="checkboxAll" type="checkbox">
                                    <label for="checkboxAll"></label>
                                </div>
                            </th>
                            <th style="width:40%">Fullname</th>
                             <th style="width:40%">Email</th>
                             <th style="width:40%">user Image</th>
                            <th style="width:10%">status</th>
                            <th style="width:10%">Manage</th>
                        </tr>
                    </thead>
                    <tbody>
                           @foreach ($users as $user)
                                <tr>
                            <td>
                                <div class="checkbox check-default">
                                    <input type="checkbox">
                                    <label></label>
                                </div>
                            </td>
                            <td>{{ $user->fullname }}</td>
                            <td>{{ $user->email }}</td>
                             <td>
                                    @if($user->user_image && $user->user_image != "no found image")
                                        <img src="{{ asset('admin/user_image/' . $user->user_image) }}" 
                                            alt="User Image" class="img-thumbnail">
                                    @else
                                        {{ 'no found image' }}
                                    @endif         
                               </td>                      
                            <td><span class="label label-info btn-small"><i class="fa fa-thumbs-o-up"></i></span></td>
                            <td style="display: flex; gap: 8px;">
                                <a href="{{ route('user.edit' , $user->id) }}" class="label label-info"><i class="fa fa-edit"></i></a>
                                   <form action="{{ route('user.destroy' , $user->id) }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    @method("DELETE")
                                     <button class="label label-important"><i class="fa fa-trash-o"></i></button>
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

<!-- OPTIONAL: Check/Uncheck All Script -->
<script>
    document.getElementById('checkboxAll').addEventListener('change', function() {
        let checked = this.checked;
        document.querySelectorAll('tbody .check-default input').forEach(el => el.checked = checked);
    });
</script>
@endsection
