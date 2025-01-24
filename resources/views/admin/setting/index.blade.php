<x-admin-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <h3 class="mb-3 text-primary">General Settings</h3>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="col-12">
                            <div
                                class="setting-nav-pills nav flex-column nav-pills text-center"
                                id="v-pills-tab"
                                role="tablist"
                                aria-orientation="vertical">
                                <a
                                    class="nav-link waves-effect waves-light active"
                                    id="v-pills-home-tab"
                                    data-toggle="pill"
                                    href="#v-pills-home"
                                    role="tab"
                                    aria-controls="v-pills-home"
                                    aria-selected="true">Accounting Days</a>
                                <a
                                    class="nav-link waves-effect waves-light"
                                    id="v-pills-profile-tab"
                                    data-toggle="pill"
                                    href="#v-pills-profile"
                                    role="tab"
                                    aria-controls="v-pills-profile"
                                    aria-selected="false">Profile</a>


                                <a
                                    class="nav-link waves-effect waves-light"
                                    id="v-pills-settings-tab"
                                    data-toggle="pill"
                                    href="#v-pills-settings"
                                    role="tab"
                                    aria-controls="v-pills-settings"
                                    aria-selected="false">Settings</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-9">
                <div
                    class="tab-content"
                    id="v-pills-tabContent">
                    <div
                        class="tab-pane fade show active"
                        id="v-pills-home"
                        role="tabpanel"
                        aria-labelledby="v-pills-home-tab">
                        <div class="row card">
                            <div class="card-body">
                                <form method="POST">
                                    @csrf
                                    <div class="col-md-4 mb-4">
                                        <label class="form-label">Accounting Days</label>
                                        <input type="number" min="1" class="form-control" placeholder="Enter Accounting Days" />
                                    </div>
                                    <div class="mt-2">
                                        <button type="submit" class="btn btn-primary mr-2">Save</button>
                                        <a class="btn btn-danger" href="{{ route('role.index') }}">Cancel</a>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                    <div
                        class="tab-pane fade"
                        id="v-pills-profile"
                        role="tabpanel"
                        aria-labelledby="v-pills-profile-tab">
                        <div class="row">
                            <div class="card">
                                <div class="card-body">
                                    <p
                                        class="font-14 mb-0">
                                        Food truck fixie
                                        locavore,
                                        accusamus
                                        mcsweeney's
                                        marfa nulla
                                        single-origin
                                        coffee squid.
                                        Exercitation +1
                                        labore velit,
                                        blog sartorial
                                        PBR leggings
                                        next level wes
                                        anderson artisan
                                        four loko
                                        farm-to-table
                                        craft beer twee.
                                        Qui photo booth
                                        letterpress,
                                        commodo enim
                                        craft beer
                                        mlkshk aliquip
                                        jean shorts
                                        ullamco ad vinyl
                                        cillum PBR. Homo
                                        nostrud organic,
                                        assumenda labore
                                        aesthetic magn a
                                        delectus
                                        mollitbooth
                                        letterpress,
                                        commodo enim
                                        craft beer
                                        mlkshk aliquip
                                        jean shorts
                                        ullamco.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="tab-pane fade"
                        id="v-pills-messages"
                        role="tabpanel"
                        aria-labelledby="v-pills-messages-tab">
                        <div class="row">
                            <div class="card">
                                <div class="card-body">
                                    <p
                                        class="font-14 mb-0">
                                        Food truck fixie
                                        locavore,
                                        accusamus
                                        mcsweeney's
                                        marfa nulla
                                        single-origin
                                        coffee squid.
                                        Exercitation +1
                                        labore velit,
                                        blog sartorial
                                        PBR leggings
                                        next level wes
                                        anderson artisan
                                        four loko
                                        farm-to-table
                                        craft beer twee.
                                        Qui photo booth
                                        letterpress,
                                        commodo enim
                                        craft beer
                                        mlkshk aliquip
                                        jean shorts
                                        ullamco ad vinyl
                                        cillum PBR. Homo
                                        nostrud organic,
                                        assumenda labore
                                        aesthetic magn a
                                        delectus
                                        mollitbooth
                                        letterpress,
                                        commodo enim
                                        craft beer
                                        mlkshk aliquip
                                        jean shorts
                                        ullamco.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="tab-pane fade"
                        id="v-pills-settings"
                        role="tabpanel"
                        aria-labelledby="v-pills-settings-tab">
                        <div class="row">
                            <div class="card">
                                <div class="card-body">
                                    <p
                                        class="font-14 mb-0">
                                        Food truck fixie
                                        locavore,
                                        accusamus
                                        mcsweeney's
                                        marfa nulla
                                        single-origin
                                        coffee squid.
                                        Exercitation +1
                                        labore velit,
                                        blog sartorial
                                        PBR leggings
                                        next level wes
                                        anderson artisan
                                        four loko
                                        farm-to-table
                                        craft beer twee.
                                        Qui photo booth
                                        letterpress,
                                        commodo enim
                                        craft beer
                                        mlkshk aliquip
                                        jean shorts
                                        ullamco ad vinyl
                                        cillum PBR. Homo
                                        nostrud organic,
                                        assumenda labore
                                        aesthetic magn a
                                        delectus
                                        mollitbooth
                                        letterpress,
                                        commodo enim
                                        craft beer
                                        mlkshk aliquip
                                        jean shorts
                                        ullamco.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Page end  -->
    </div>

</x-admin-layout>