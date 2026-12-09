@extends('layouts.app')

@section('title', 'Login — ' . config('app.name', 'FunnelSaaS'))

@section('content')
    <section class="py-5">
        <div class="container py-lg-4">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-5">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4 p-lg-5">
                            <div class="text-center mb-4">
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-2">
                                    Merchant Login
                                </span>
                                <h1 class="h3 fw-bold mb-1">মার্চেন্ট লগইন</h1>
                                <p class="text-secondary small mb-0">আপনার স্টোর ড্যাশবোর্ডে প্রবেশ করুন</p>
                            </div>

                            <form method="POST" action="{{ route('login.attempt') }}" class="d-flex flex-column gap-3">
                                @csrf

                                <div>
                                    <label for="email" class="form-label fw-medium">ইমেইল ঠিকানা</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                        <input id="email"
                                               type="email"
                                               name="email"
                                               value="{{ old('email') }}"
                                               class="form-control @error('email') is-invalid @enderror"
                                               placeholder="merchant@example.com"
                                               required
                                               autofocus>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div>
                                    <label for="password" class="form-label fw-medium">পাসওয়ার্ড</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                        <input id="password"
                                               type="password"
                                               name="password"
                                               class="form-control @error('password') is-invalid @enderror"
                                               placeholder="••••••••"
                                               required>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="remember">
                                            মনে রাখুন (Remember me)
                                        </label>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg w-100 d-flex align-items-center justify-content-center gap-2 mt-2">
                                    <i class="bi bi-box-arrow-in-right"></i>
                                    <span>ড্যাশবোর্ডে লগইন করুন</span>
                                </button>
                            </form>

                            <hr class="my-4">

                            <div class="text-center small text-secondary">
                                নতুন মার্চেন্ট?
                                <a href="{{ route('register') }}" class="fw-semibold text-primary text-decoration-none">
                                    ৩০ সেকেন্ডে ফ্রি স্টোর খুলুন (&#2547;৫০ বোনাস)
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
