@extends('admin.layout.master')

@section('main-title')
    contacts-index
@endsection

@section('main-content')
<div class="content">
    <!-- PAGE TITLE -->
    <div class="page-title">
        <h2>Manage contacts </h2>
    </div>

    <!-- ACTION BUTTONS -->
   

    <!-- ROLE TABLE -->
    <div class="col-md-12">
        <div class="grid simple">
            <div class="grid-body no-border">
                <br>
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th style="width:5%">ID</th>
                            <th style="width:70%">full_name</th>
                            <th style="width:25%">Email</th>
                             <th style="width:25%">Phone</th>
                              <th style="width:25%">services</th>
                               <th style="width:25%">message</th>
                        </tr>
                    </thead>
                    <tbody>
                      @foreach ($contacts as $contact)
                            <tr>
                            <td>{{ $contact->id }}</td>
                            <td>{{ $contact->full_name }}</td>
                            <td>{{ $contact->email }}</td>
                            <td>{{ $contact->phone }}</td>
                             <td>{{ $contact->service }}</td>
                              <td>{{ $contact->message }}</td>
                            
                        </tr>
                      @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
