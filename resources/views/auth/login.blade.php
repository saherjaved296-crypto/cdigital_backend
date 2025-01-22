<x-guest-layout>



    <!-- Session Status -->
    <!-- <div class="accountbg"></div> -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8 p-0">
                <div style="background:url('/assets/images/bg.webp');width:100%;height:100%;background-position:center"></div>
            </div>
            <div class="col-md-4 p-0">
                <div class="card border-0 m-0">
                    <div class="card-body d-flex justify-content-center align-items-center min-vh-100">
                        <x-auth-session-status class="mb-4" :status="session('status')" />

                        <div class="box w-75">
                            @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                            <div class="text-center">
                                <a href="/" class="logo logo-admin">
                                    <h3 class="text-primary mb-5">CDigital Accounts</h3>
                                </a>
                            </div>
                            <div class="text-center">
                                <form method="POST" action="{{ route('login') }}">
                                    @csrf
                                    <div class="form-group row">
                                        <div class="col-12">
                                            <input
                                                class="form-control"
                                                type="email"
                                                required=""
                                                placeholder="Username" name="email" />
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-12">
                                            <input
                                                class="form-control"
                                                type="password"
                                                required=""
                                                placeholder="Password" name="password" />
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-12 text-left">
                                            <div class="custom-control custom-checkbox">
                                                <input
                                                    type="checkbox"
                                                    class="custom-control-input"
                                                    id="customCheck1" />
                                                <label
                                                    class="custom-control-label"
                                                    for="customCheck1">Remember me</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group text-center row m-t-20">
                                        <div class="col-12">
                                            <button
                                                class="btn btn-danger btn-block waves-effect waves-light"
                                                type="submit">
                                                Log In
                                            </button>
                                        </div>
                                    </div>



                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-guest-layout>