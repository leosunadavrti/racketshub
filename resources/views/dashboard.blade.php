@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h4 class="py-3 mb-4">Dashboard</h4>
    <p>Bem-vindo ao seu painel, <strong id="user-name-main">carregando...</strong>!</p>
    <p>O conteúdo principal da página virá aqui.</p>
@endsection

@section('page-script')
    <script>
        // Este script é executado depois do script principal do layout
        document.addEventListener('DOMContentLoaded', function() {
            // A variável window.RacketHub é definida no script do layout principal (layouts/app.blade.php)
            // Usamos um pequeno atraso para garantir que o script principal já foi executado.
            setTimeout(() => {
                if (window.RacketHub && window.RacketHub.user) {
                    document.getElementById('user-name-main').textContent = window.RacketHub.user.name;
                }
            }, 100);
        });
    </script>
@endsection
