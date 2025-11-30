<x-main.header></x-main.header>
<div class="auth-fluid">
    <!--Auth fluid left content -->
    <div class="auth-fluid-form-box">
        <div class="align-items-center d-flex h-100">
            <div class="card-body">

                <!-- title-->
                <h4 class="mt-0">Sign In - Santri</h4>
                <p class="text-muted mb-4">Enter your NIS and password to access account.</p>

                <!-- form -->
                @if (session('error'))
                    <div style="color:red">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div style="color:red">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('santri.login.attempt') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="emailaddress" class="form-label">Nomer Induk Santri (NIS)</label>
                        <input class="form-control" value="{{ old('nis') }}" name="nis" type="text"
                            id="emailaddress" required placeholder="masukkan nis">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input class="form-control" value="{{ old('password') }}" name="password" type="password"
                            required id="password" placeholder="masukkan password">
                    </div>
                    <div class="d-grid mb-0 text-center">
                        <button class="btn btn-primary" type="submit"><i class="mdi mdi-login"></i> Log In </button>
                    </div>

                </form>
                <!-- end form-->

            </div> <!-- end .card-body -->
        </div> <!-- end .align-items-center.d-flex.h-100-->
    </div>
    <!-- end auth-fluid-form-box-->

    <!-- Auth fluid right content -->
    <div class="auth-fluid-right text-center">
        <div class="auth-user-testimonial">
            <h2 class="mb-3">EMIS LPQ</h2>
            <p>
                - Form Santri
            </p>
        </div> <!-- end auth-user-testimonial-->
    </div>
    <!-- end Auth fluid right content -->
</div>
<!-- end auth-fluid-->
<x-main.footer></x-main.footer>
