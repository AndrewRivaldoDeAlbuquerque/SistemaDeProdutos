@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="page-header mb-4">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-1">Detalhes do Produto</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('produto.index') }}">Produtos</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Detalhes</li>
                            </ol>
                        </nav>
                    </div>
                    <a href="{{ route('produto.index') }}" class="btn btn-light">
                        <i class="bi bi-arrow-left me-2"></i>Voltar
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-4 text-center">
                                <div class="bg-light p-4 rounded mb-3">
                                    <i class="bi bi-box-seam" style="font-size: 4rem; color: #6c757d;"></i>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <h2 class="mb-3">{{ $produto->name }}</h2>
                                <div class="mb-2">
                                    <span class="badge bg-primary bg-opacity-10 text-primary">
                                        {{ ucfirst($produto->category) }}
                                    </span>
                                </div>
                                <h4 class="text-primary mb-3">R$ {{ number_format($produto->price, 2, ',', '.') }}</h4>
                                <p class="mb-4">{{ $produto->description }}</p>

                                <div class="d-flex align-items-center mb-3">
                                    <div class="me-4">
                                        <div class="text-muted small">Estoque</div>
                                        <div class="h5 mb-0">{{ $produto->stock }} unidades</div>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Cadastrado em</div>
                                        <div class="h6 mb-0">{{ $produto->created_at->format('d/m/Y H:i') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between border-top pt-3">
                            <a href="{{ route('produto.edit', $produto->id) }}" class="btn btn-primary">
                                <i class="bi bi-pencil me-1"></i> Editar
                            </a>
                            <form action="{{ route('produto.destroy', $produto->id) }}" method="POST"
                            onsubmit="return confirm('Tem certeza que deseja excluir este produto?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-delete action-btn" title="Excluir">
                                <i class="bi bi-trash"></i>
                            </button>
                            </form>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
