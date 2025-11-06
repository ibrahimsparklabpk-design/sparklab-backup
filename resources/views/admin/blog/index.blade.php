@extends('admin.layout.master')

@section('main-title')
    Blog-index
@endsection

@section('main-content')
<div class="content">
    <!-- PAGE TITLE -->
    <div class="page-title">
        <h2>Manage Blogs</h2>
    </div>

    <!-- ACTION BUTTONS -->
    <div class="mb-3 row">
        <div class="col-md-12">
            <a href="#" id="activeAll" class="btn btn-primary tip" title="Active Selected">
                <i class="fa fa-eye"></i>
            </a>
            <a href="#" id="deactiveAll" class="btn btn-primary tip" title="Deactive Selected">
                <i class="fa fa-eye-slash"></i>
            </a>
            <a href="#" id="deleteAll" class="btn btn-primary tip" title="Delete Selected">
                <i class="fa fa-trash"></i>
            </a>
            <a href="{{ route('blog.create') }}" class="btn btn-primary tip" title="Create">
                <i class="fa fa-plus"></i>
            </a>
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
                            <th style="width:40%">Title</th>
                            <th style="width:40%">Description</th>
                            <th style="width:40%">Featured Image</th>
                            <th style="width:10%">Status</th>
                            <th style="width:10%">Manage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($blogs as $blog)
                            <tr>
                                <td>
                                    <div class="checkbox check-default">
                                        <input type="checkbox">
                                        <label></label>
                                    </div>
                                </td>
                                <td>{{ $blog->title }}</td>
                                <td>{{ $blog->description }}</td>
                                <td>
                                    @if($blog->featured_image)
                                        <img src="{{ $blog->featured_image }}"
                                             alt="{{ $blog->title }}"
                                             class="img-thumbnail" width="100">
                                    @else
                                        {{ "no found image" }}
                                    @endif
                                </td>
                                <td>
                                    @if($blog->status == 0)
                                        <a href="{{ route('blog.status', $blog->id) }}">
                                            <span class="label label-info btn-small">
                                                <i class="fa fa-thumbs-o-up"></i>
                                            </span>
                                        </a>
                                    @else
                                        <a href="{{ route('blog.status', $blog->id) }}">
                                            <span class="label label-danger btn-small">
                                                <i class="fa fa-thumbs-o-down"></i>
                                            </span>
                                        </a>
                                    @endif
                                </td>
                                <td style="display: flex; gap: 8px;">
                                    <a href="{{ route('blog.edit', $blog->id) }}" class="label label-info">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form action="{{ route('blog.destroy', $blog->id) }}"
                                          enctype="multipart/form-data"
                                          method="post">
                                        @csrf
                                        @method('DELETE')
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

<!-- OPTIONAL: Check/Uncheck All Script -->
<script>
    document.getElementById('checkboxAll').addEventListener('change', function() {
        let checked = this.checked;
        document.querySelectorAll('tbody .check-default input').forEach(el => el.checked = checked);
    });
</script>
@endsection
