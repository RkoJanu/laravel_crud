@extends('layouts.app')
@section('main')
 <div class="row">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5>Staff Details</h5>
                    <div class="col-auto ">
                        <a href="create" class="btn btn-primary">
                            Add Staff
                        </a>
                    </div>
                </div>
                        <div class="col-md-12 table-responsive mt-3">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Staff Name</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>phone Number</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($staffs as $staff)
                        <tr>
                            <td>{{$staff->id}}</td>
                            <td>{{$staff->staff_name}}</td>
                            <td>{{$staff->email}}</td>
                            <td>{{$staff->address}}</td>
                            <td>{{$staff->phone_number}}</td>
                            <td>
                                <a href="/{{$staff->id}}/edit" class="btn btn-warning btn-sm">Edit</a>
                                <a href="delete/{{$staff->id}}" onclick="return confirm('Are you sure you want to delete?')" class="btn btn-danger btn-sm">Delete</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>


        </div>
@endsection
