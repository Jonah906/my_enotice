@extends('layouts.app')
@section('title')
 Create
@endsection
@section('content')

    <div class="page-wrapper">

        @include('partials.navbar')

                  <!-- Page Content-->
                  <div class="page-content">
                    <div class="container-fluid"> 
                       
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">
        
                                        <h4 class="mt-0 header-title">Users</h4>
                                        <p class="text-muted mb-4" >
                                            @if(!empty($permissionsAdd))
                                              <a href="{{ route('user.create') }}" class="btn btn-info px-4 align-self-center report-btn float-right">Create New</a>
                                            @endif
                                        </p>
        
                                        <div class="table-responsive">
                                            <table class="table table-striped mb-0">
                                                <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>First Name</th>
                                                    <th>Last Name</th>
                                                    <th>Email</th>
                                                    <th>Department</th>
                                                    <th>Role</th>
                                                    <th>Contact Number</th>
                                                    <th>Created Date</th>
                                                    @if (!empty($permissionsDelete) || !empty($permissionsEdit))
                                                        <th>Action</th>
                                                    @endif                       
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @forelse ($users as $user)
                                                <tr>
                                                    <th scope="row">{{ $loop->iteration }}</th>
                                                    <td>{{ $user->fname }}</td>
                                                    <td>{{ $user->lname }}</td>
                                                    <td>{{ $user->email }}</td>
                                                    <td>{{ $user->departments->name }}</td>
                                                    <td>{{ $user->user_roles->name }}</td>
                                                    <td>{{ $user->phone }}</td>
                                                
                                                    <td>{{ $user->created_at }}</td>

                                                    <td>  
                                                        @if(!empty($permissionsEdit))
                                                           <a href="{{ route('user.edit', $user->id) }}" class=""><i class="fas fa-edit text-success"></i></a>
                                                        @endif
                                                        @if(!empty($permissionsDelete))
                                                            <a href="{{ route('user.destroy', $user->id) }}" class="" onclick="confirmation(event)"><i class="fas fa-trash-alt text-danger ml-2"></i></a>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @empty
                                                   <tr>
                                                      <td colspan="100%">Record not Found</td>
                                                   </tr>
                                                @endforelse
                                                
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                        </div> 
    
                    </div>
    
                    @include('partials.footer')
                </div>

    </div>


@endsection