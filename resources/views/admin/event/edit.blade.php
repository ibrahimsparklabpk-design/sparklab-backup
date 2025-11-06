@extends('admin.layout.master')
@section('main-title')
    Event-create
@endsection

@section('main-content')
<div class="content">
    <!-- PAGE TITLE -->
    <div class="page-title">
        <h2>Add Event</h2>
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

                                <form action="{{ route('event.update' , $events->id) }}" enctype="multipart/form-data" method="post">
                                    @csrf
                                    @method("put")
                                    <div class="row column-seperation">

                                        <!-- LEFT COLUMN: Basic Information -->
                                        <div class="col-md-6">
                                            <h4>Basic Information</h4>

                                            <div class="row form-row">
                                                    <div class="col-md-12">
                                                        <input type="text" name="title" id="event_title"
                                                            class="form-control @error('title') is-invalid @enderror"
                                                            placeholder="Event Title"
                                                            value="{{ old('title', $events->title) }}">
                                                        @error('title')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="row form-row">
                                                    <div class="col-md-12">
                                                        <input type="text" name="slug" id="event_slug"
                                                            class="form-control @error('slug') is-invalid @enderror"
                                                            placeholder="Slug"
                                                            value="{{ old('slug', $events->slug) }}"
                                                            readonly>
                                                        @error('slug')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>


                                            <div class="row form-row">
                                                <div class="col-md-12">
                                                    <input type="date" name="event_date" 
                                                        class="form-control @error('event_date') is-invalid @enderror"
                                                        placeholder="Event Date"  value="{{ $events->event_date }}" >
                                                    @error('event_date')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="row form-row">
                                                <div class="col-md-12" style="margin-block: 2rem">
                                                    <textarea id="blogDescription" name="description"
                                                        class="form-control @error('description') is-invalid @enderror"
                                                        placeholder="Enter event description...">{{ $events->description }}</textarea>
                                                    @error('description')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="row form-row">
                                                <div class="col-md-12">
                                                    <input type="text" name="location" 
                                                        class="form-control @error('location') is-invalid @enderror"
                                                        placeholder="Location" value="{{ $events->location }}">
                                                    @error('location')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="row form-row">
                                                <div class="col-md-12">
                                                    <input type="text" name="category"
                                                        class="form-control @error('category') is-invalid @enderror"
                                                        placeholder="Category"  value="{{ $events->category }}">
                                                    @error('category')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end left column -->

                                        <!-- RIGHT COLUMN: Meta & Featured Image -->
                                        <div class="col-md-6">
                                            <h4>Meta & Media</h4>

                                            <div class="row form-row">
                                                <div class="col-md-12" style="margin-bottom: 2rem">
                                                    <textarea id="metaDescription" name="meta_description"
                                                        class="form-control @error('meta_description') is-invalid @enderror"
                                                        placeholder="Meta Description">{{ $events->meta_description }}</textarea>
                                                    @error('meta_description')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="row form-row">
                                                <div class="col-md-12" style="margin: 0">
                                                    <input type="text" name="meta_keyword"
                                                        class="form-control tagsinput @error('meta_keyword') is-invalid @enderror"
                                                        placeholder="Meta Keywords" value="{{ $events->meta_keyword }}">
                                                    @error('meta_keyword')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="row form-row">
                                                    <div class="col-md-12">
                                                        <label>Featured Image</label>
                                                        <input type="file" name="featured_image" id="featured_image"
                                                            class="form-control "
                                                            accept="image/*" onchange="previewImage(event)">
                                                    </div>
                                                </div>

                                                <!-- Image preview box -->
                                                <div class="mt-2" style="margin-bottom: 1rem">
                                                    <img id="preview" 
                                                        src="{{ isset($events) && $events->featured_image ? asset('admin/event_image/' . $events->featured_image) : '#' }}" 
                                                        alt="Preview"
                                                        style="max-width: 200px; {{ isset($events) && $events->featured_image ? '' : 'display:none;' }} border:1px solid #ddd; padding:5px; border-radius:6px;"/>
                                                </div>

                                          <div class="row form-row">
                                            <div class="col-md-12">
                                                <label>Bulk Images</label>
                                                <input type="file" name="images[]" id="bulkImages" class="form-control"
                                                    accept="image/*" multiple>
                                            </div>
                                        </div>

                                        <!-- Purani images ka preview -->
                                       @if(isset($events) && $events->eventDetails)
                                        <div class="mt-3 row">
                                            @foreach($events->eventDetails as $detail)
                                                <div class="mb-3 text-center col-md-3">
                                                    <img src="{{ asset('admin/event_image/bulk_images/' . $detail->images) }}"
                                                        style="width: 120px; height: 100px; object-fit: cover; border-radius: 8px; border:1px solid #ccc;">
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                        <!-- Nayi selected images ka preview -->
                                        <div class="mt-3 row" id="previewImages"></div>

                                            <div class="row form-row">
                                                <div class="col-md-12">
                                                    <select name="status" class="form-control @error('status') is-invalid @enderror">
                                                        <option value="">Select</option>
                                                        <option value="0" {{ ($events->status == '0') ? 'selected' : null }}>Active</option>
                                                        <option value="1"  {{ ($events->status == '1') ? 'selected' : null }}>Deactive</option>
                                                    </select>
                                                    @error('status')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end right column -->

                                    </div>
                                    <!-- end row column-seperation -->

                                    <div class="form-actions">
                                        <button id="submit" class="btn btn-danger btn-cons" type="submit">
                                            <i class="fa fa-save"></i> Save
                                        </button>
                                        <a href="{{ route('event.index') }}" class="btn btn-primary btn-cons" type="button">
                                            <i class="fa fa-times"></i> Cancel
                                        </a>
                                    </div>
                                </form>

                            </div>
                            <!-- end grid-body -->
                        </div>
                        <!-- end grid simple -->
                    </div>
                </div>
                <!-- end row -->
            </div>
        </div>
        <!-- end grid simple -->
    </div>
</div>
@endsection
