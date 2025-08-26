@extends('layouts.index')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Registration part</h4>
                </div>
                <div class="card-body">
                    <form action="{{  }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="name">Full Name</label>
                            <input id="name"
                            name="full_name"
                            type="text"
                            placeholder="Enter your full name"
                            >
                        </div>
                            <div class="mb-3">
                            <label class="form-label" for="username">UserName</label>
                            <input id="username"
                            name="username"
                            type="text"
                            placeholder="Enter your username"
                            >
                        </div>

                           <div class="mb-3">
                            <label class="form-label" for="username">email</label>
                            <input id="email"
                            name="email"
                            type="email"
                            placeholder="Enter your email"
                            >
                        </div>

                         <div class="mb-3">
                            <label class="form-label" for="password">Password</label>
                            <input id="password"
                            name="password"
                            type="password"
                            placeholder="Enter your password"
                            >
                        </div>

                        <button type="submit" class="btn btn-primary">Submit</button>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection
