@extends('adminlte::page')

@section('title', 'Editar Perfil')

@section('content_header')
    <h1>Editar Perfil</h1>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Informações do Perfil</h3>
        </div>
        <div class="card-body">
            <!-- Exibe uma mensagem de sucesso se a atualização for concluída -->
            @if(session('status') == 'profile-updated')
                <div class="alert alert-success">
                    Perfil atualizado com sucesso!
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="form-group">
                    <label for="name">Nome</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', Auth::user()->name) }}" required>
                </div>

                <div class="form-group mt-3">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', Auth::user()->email) }}" required>
                </div>

                <div class="form-group">
                    <label for="editUserPassword">Nova Senha</label>
                    <div class="input-group">
                        <input type="password" name="password" id="editUserPassword" class="form-control" 
                               placeholder="Deixe em branco para manter a senha atual" minlength="8" >
                        <div class="input-group-append">
                            <span class="input-group-text" id="togglePassword" style="cursor: pointer;">
                                <i class="fas fa-eye" id="eyeIcon"></i>
                            </span>
                        </div>
                    </div>
                    <small class="form-text text-muted">
                        A senha deve ter no mínimo 8 caracteres, incluindo letras maiúsculas, minúsculas, números e caracteres especiais.
                    </small>
                    <div id="passwordStrength" class="mt-2"></div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirmar Nova Senha</label>
                    <div class="input-group">
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" 
                               placeholder="Confirme a nova senha" minlength="8" >
                        <div class="input-group-append">
                            <span class="input-group-text" id="togglePasswordConfirm" style="cursor: pointer;">
                                <i class="fas fa-eye" id="eyeIconConfirm"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="form-group mt-3">
                    <button type="submit" class="btn btn-primary">Atualizar Perfil</button>
                </div>
            </form>
        </div>
    </div>

    @push('js')
        <script>
            // Função para alternar visibilidade da senha
            document.getElementById('togglePassword').addEventListener('click', function () {
                const passwordField = document.getElementById('editUserPassword');
                const eyeIcon = document.getElementById('eyeIcon');
                if (passwordField.type === 'password') {
                    passwordField.type = 'text';
                    eyeIcon.classList.remove('fa-eye');
                    eyeIcon.classList.add('fa-eye-slash');
                } else {
                    passwordField.type = 'password';
                    eyeIcon.classList.remove('fa-eye-slash');
                    eyeIcon.classList.add('fa-eye');
                }
            });

            // Função para alternar visibilidade da senha de confirmação
            document.getElementById('togglePasswordConfirm').addEventListener('click', function () {
                const passwordFieldConfirm = document.getElementById('password_confirmation');
                const eyeIconConfirm = document.getElementById('eyeIconConfirm');
                if (passwordFieldConfirm.type === 'password') {
                    passwordFieldConfirm.type = 'text';
                    eyeIconConfirm.classList.remove('fa-eye');
                    eyeIconConfirm.classList.add('fa-eye-slash');
                } else {
                    passwordFieldConfirm.type = 'password';
                    eyeIconConfirm.classList.remove('fa-eye-slash');
                    eyeIconConfirm.classList.add('fa-eye');
                }
            });

            // Função para verificar a força da senha
            document.getElementById('editUserPassword').addEventListener('input', function () {
                const password = this.value;
                const strengthBar = document.getElementById('passwordStrength');
                const regexWeak = /^(?=.*[a-z]).{8,}$/;  // Pelo menos 8 caracteres e uma letra minúscula
                const regexMedium = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;  // Letra maiúscula, minúscula e número
                const regexStrong = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/; // Maiúscula, minúscula, número e caractere especial

                if (password.length === 0) {
                    strengthBar.innerHTML = '';
                    return;
                }

                if (regexStrong.test(password)) {
                    strengthBar.innerHTML = '<span class="text-success">Senha forte</span>';
                    strengthBar.style.color = 'green';
                } else if (regexMedium.test(password)) {
                    strengthBar.innerHTML = '<span class="text-warning">Senha média</span>';
                    strengthBar.style.color = 'orange';
                } else if (regexWeak.test(password)) {
                    strengthBar.innerHTML = '<span class="text-danger">Senha fraca</span>';
                    strengthBar.style.color = 'red';
                } else {
                    strengthBar.innerHTML = '<span class="text-muted">Senha muito fraca</span>';
                    strengthBar.style.color = 'gray';
                }
            });
        </script>
    @endpush
@endsection
