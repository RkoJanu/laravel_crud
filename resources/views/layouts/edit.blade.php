@extends('layouts.app')
@Section('main')

    <form action="/{{ $staff->id }}/update" method="POST">
        @csrf
        @method('PUT')
        <a href="/">Home</a>
        <div class="row g-3 mt-3 d-block mx-auto">
            <div class="col">
                <div class="mb-3">
                    <label for="staff_name" class="form-label">Staff name</label>
                    <input type="text" class="form-control @if ($errors->has('staff_name')) is-invalid @endif" value="{{ old('staff_name', $staff->staff_name) }}" id="staff_name" name="staff_name">
                </div>
            </div>

            <div class="col">
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="text" class="form-control @if ($errors->has('email')) is-invalid @endif" value="{{ old('email', $staff->email)}}" id="email" name="email">
                </div>
            </div>
            <div class="col">
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" class="form-control @if ($errors->has('address')) is-invalid @endif" value="{{ old('address', $staff->address) }}" id="address" name="address">
                </div>
            </div>
            <div class="col">
                <div class="mb-3">
                    <label for="Phone_number" class="form-label">Phone number</label>
                    <input type="text" class="form-control @if ($errors->has('phone_number')) is-invalid @endif" value="{{ old('phone_number', $staff->phone_number) }}" id="phone_number" name="phone_number">
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Update Staff</button>
            </div>
    </form>
@endsection
