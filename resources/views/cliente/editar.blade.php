@extends('layouts.cafe')

@section('title', 'Editar mi perfil')

@section('hero')
    <div class="eyebrow">Tu rincón en La Pérgola</div>
    <h1>Edita tu información.</h1>
    <p>Mantén tus datos actualizados para que podamos atenderte mejor.</p>
@endsection

@section('content')
    @if (session('mensaje'))
        <div class="alert alert-success" id="flash-msg">{{ session('mensaje') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-error">Revisa los campos marcados antes de continuar.</div>
    @endif

    {{-- Datos personales --}}
    <section class="panel" style="max-width:720px;margin-inline:auto">
        <div class="panel-head">
            <div><h2>Mis datos</h2><p class="subtle">Puedes actualizar tu nombre, teléfono y dirección.</p></div>
            <a href="{{ route('cliente.perfil') }}" class="button button-light">&larr; Volver al perfil</a>
        </div>
        <form id="form-datos-cliente" action="{{ route('cliente.actualizar') }}" method="POST">@csrf @method('PUT')
            <div class="form-grid">
                <div class="field full">
                    <label for="nombre_completo">Nombre completo</label>
                    <input id="nombre_completo" name="nombre_completo" value="{{ old('nombre_completo', $user->nombre_completo) }}" required maxlength="120">
                    @error('nombre_completo')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="telefono_display">Teléfono <span class="field-hint">· opcional</span></label>
                    <input id="telefono_display" type="tel" placeholder="Número de teléfono" style="padding-left:52px">
                    <input type="hidden" id="telefono" name="telefono" value="{{ old('telefono', $user->telefono) }}">
                    @error('telefono')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="direccion">Dirección <span class="field-hint">· opcional</span></label>
                    <input id="direccion" name="direccion" value="{{ old('direccion', $user->direccion) }}" maxlength="255">
                    @error('direccion')<div class="error">{{ $message }}</div>@enderror
                </div>
            </div>
            <button class="button" type="submit">Guardar cambios</button>
        </form>
    </section>

    {{-- Cambiar contraseña --}}
    <section class="panel" style="max-width:720px;margin-inline:auto;margin-top:0">
        <div class="panel-head">
            <div><h2>Cambiar contraseña</h2><p class="subtle">Debes confirmar tu contraseña actual antes de establecer una nueva.</p></div>
        </div>
        <form action="{{ route('cliente.contrasena') }}" method="POST">@csrf @method('PUT')
            <div class="form-grid">
                <div class="field full">
                    <label for="password_actual">Contraseña actual</label>
                    <input id="password_actual" type="password" name="password_actual" required autocomplete="current-password">
                    @error('password_actual')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="password_new">Nueva contraseña</label>
                    <div style="position:relative">
                        <input id="password_new" type="password" name="password" required autocomplete="new-password" style="padding-right:42px">
                        <button type="button" onclick="var i=document.getElementById('password_new');i.type=i.type==='password'?'text':'password'" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#697467;font-size:16px" title="Mostrar/ocultar">👁</button>
                    </div>
                    <div class="field-hint">Mínimo 8 caracteres, una mayúscula, una minúscula y un número.</div>
                    @error('password')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="password_confirmation">Confirmar nueva contraseña</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
                    @error('password_confirmation')<div class="error">{{ $message }}</div>@enderror
                </div>
            </div>
            <button class="button" type="submit">Cambiar contraseña</button>
        </form>
    </section>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@23.3.2/build/css/intlTelInput.css">
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@23.3.2/build/js/intlTelInput.min.js"></script>
    <script>
        var telInput = document.querySelector("#telefono_display");
        var hiddenTel = document.querySelector("#telefono");
        var formCliente = document.querySelector("#form-datos-cliente");

        var itiCliente = window.intlTelInput(telInput, {
            initialCountry: "cr",
            preferredCountries: ["cr", "us", "mx", "gt", "hn", "ni", "pa", "sv"],
            separateDialCode: true,
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@23.3.2/build/js/utils.js"
        });

        if (hiddenTel.value) {
            itiCliente.setNumber(hiddenTel.value);
        }

        if (formCliente) {
            formCliente.addEventListener('submit', function() {
                var num = itiCliente.getNumber();
                hiddenTel.value = num || telInput.value.trim();
            });
        }
    </script>
    @if (session('mensaje') || session('error'))
    <script>
        setTimeout(function(){
            var el = document.getElementById('flash-msg');
            if(el){
                el.style.transition = 'opacity 0.8s ease, max-height 0.8s ease, margin 0.8s ease, padding 0.8s ease';
                el.style.overflow = 'hidden';
                el.style.maxHeight = el.scrollHeight + 'px';
                
                requestAnimationFrame(function(){
                    el.style.opacity = '0';
                    el.style.maxHeight = '0px';
                    el.style.marginTop = '0px';
                    el.style.marginBottom = '0px';
                    el.style.paddingTop = '0px';
                    el.style.paddingBottom = '0px';
                });

                setTimeout(function(){
                    el.remove();
                }, 850);
            }
        }, 4000);
    </script>
    @endif
@endsection
