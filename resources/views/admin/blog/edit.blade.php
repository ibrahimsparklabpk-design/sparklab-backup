@extends('admin.layout.master')
@section('main-title')
    Blog-edit
@endsection

@section('main-content')
<div class="content">
    <!-- PAGE TITLE -->
    <div class="page-title">
        <h2>Edit Blog</h2>
    </div>

    <!-- PLACE PAGE CONTENT HERE -->
    <div class="col-md-14">
        <div class="grid simple">
            <div class="grid-body no-border">
                <div class="row">
                    <div class="col-md-12">
                        <div class="grid simple">
                            <div class="grid-title no-border"></div>
                            <div class="grid-body no-border">
                                <form action="{{ route('blog.update', $blogs->id) }}" enctype="multipart/form-data" method="post">
                                    @csrf
                                    @method('put')
                                    
                                    <div class="row column-seperation">

                                        <!-- LEFT COLUMN: Basic Information -->
                                        <div class="col-md-6">
                                            <h4>Basic Information</h4>

                                            <!-- Title -->
                                            <div class="row form-row">
                                                <div class="col-md-12">
                                                    <input type="text" name="title" id="title"
                                                        class="form-control @error('title') is-invalid @enderror" 
                                                        placeholder="Blog Title" 
                                                        value="{{ old('title', $blogs->title) }}">
                                                    @error('title')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Slug -->
                                            <div class="row form-row">
                                                <div class="col-md-12">
                                                    <input type="text" name="slug" id="slug"
                                                        class="form-control @error('slug') is-invalid @enderror" 
                                                        placeholder="Slug" 
                                                        value="{{ old('slug', $blogs->slug) }}"
                                                        readonly>
                                                    @error('slug')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>


                                            <!-- Description -->
                                            <div class="row form-row">
                                                <div class="col-md-12" style="margin-block: 2rem">
                                                    <textarea id="blogDescription" name="description" 
                                                              class="form-control @error('description') is-invalid @enderror" 
                                                              placeholder="Enter blog content...">{{  $blogs->description }}</textarea>
                                                    @error('description')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Category -->
                                            <div class="row form-row">
                                                <div class="col-md-12">
                                                    <input type="text" name="category" 
                                                           class="form-control @error('category') is-invalid @enderror" 
                                                           placeholder="Category" value="{{$blogs->category }}">
                                                    @error('category')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                        </div> <!-- end left column -->

                                        <!-- RIGHT COLUMN: Meta & Featured Image -->
                                        <div class="col-md-6">
                                            <h4>Meta & Media</h4>

                                            <!-- Meta Description -->
                                            <div class="row form-row">
                                                <div class="col-md-12" style="margin-bottom: 2rem">
                                                    <textarea id="metaDescription" name="meta_description" 
                                                              class="form-control @error('meta_description') is-invalid @enderror" 
                                                              placeholder="Meta Description"></textarea>
                                                </div>
                                            </div>

                                            <!-- Meta Keywords -->
                                            <div class="row form-row">
                                                <div class="col-md-12">
                                                    <input type="text" name="meta_keyword" 
                                                           class="form-control tagsinput" 
                                                           placeholder="Meta Keywords" 
                                                           value="{{$blogs->meta_keyword }}">
                                                </div>
                                            </div>

                                            <!-- Featured Image -->
                                          <div class="row form-row">
                                                    <div class="col-md-12">
                                                        <label>Featured Image</label>
                                                        <input type="file" name="featured_image" id="featured_image"
                                                            class="form-control @error('featured_image') is-invalid @enderror"
                                                            accept="image/*" onchange="previewImage(event)">
                                                        @error('featured_image')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- Image preview box -->
                                                <div class="mt-2" style="margin-bottom: 1rem">
                                                    <img id="preview" 
                                                        src="{{ isset($blogs) && $blogs->featured_image ? asset('admin/blog_image/' . $blogs->featured_image) : '#' }}" 
                                                        alt="Preview"
                                                        style="max-width: 200px; {{ isset($blogs) && $blogs->featured_image ? '' : 'display:none;' }} border:1px solid #ddd; padding:5px; border-radius:6px;"/>
                                                </div>

                                            <!-- Status -->
                                            <div class="row form-row">
                                                <div class="col-md-12">
                                                    <select name="status" 
                                                            class="form-control @error('status') is-invalid @enderror">
                                                        <option value="">Select Status</option>
                                                        <option value="0" {{ old('status', $blogs->status) == '0' ? 'selected' : '' }}>Active</option>
                                                        <option value="1" {{ old('status', $blogs->status) == '1' ? 'selected' : '' }}>Deactive</option>
                                                    </select>
                                                    @error('status')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                        </div> <!-- end right column -->

                                    </div> <!-- end row column-seperation -->

                                    <!-- FORM ACTIONS -->
                                    <div class="form-actions">
                                        <button id="submit" class="btn btn-danger btn-cons" type="submit">
                                            <i class="fa fa-save"></i> Save
                                        </button>
                                        <a href="{{ route('blog.index') }}" class="btn btn-primary btn-cons" type="button">
                                            <i class="fa fa-times"></i> Cancel
                                        </a>
                                    </div>

                                </form>

                            </div> <!-- end grid-body -->
                        </div> <!-- end grid simple -->
                    </div>
                </div> <!-- end row -->
            </div>
        </div> <!-- end grid simple -->
    </div>
</div>
@endsection
