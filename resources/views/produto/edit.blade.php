<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Editar Produto - Sistema</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --light-color: #f8f9fa;
            --dark-color: #212529;
        }
        body {
            background-color: #f5f7fb;
            color: #333;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.25);
        }
        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            padding: 10px 25px;
            border-radius: 6px;
            font-weight: 500;
        }
        .btn-primary:hover {
            background-color: var(--secondary-color);
        }
        .page-header {
            background: linear-gradient(135deg, #4361ee 0%, #3f37c9 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            border-radius: 10px;
        }
        .form-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        .form-section {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .product-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #eee;
        }
    </style>
</head>

<body>
    <div class="container py-4">
        <div class="page-header mb-4">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-1">Editar Produto</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('produto.index') }}" class="text-white">Produtos</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('produto.show', $produto->id) }}" class="text-white">{{ Str::limit($produto->name, 20) }}</a></li>
                                <li class="breadcrumb-item active text-white-50" aria-current="page">Editar</li>
                            </ol>
                        </nav>
                    </div>
                    <a href="{{ route('produto.index') }}" class="btn btn-light">
                        <i class="bi bi-arrow-left me-2"></i>Voltar
                    </a>
                </div>
            </div>
        </div>

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <div>
                                <h6 class="mb-1">Por favor, verifique os seguintes erros:</h6>
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="form-section">
                    <div class="d-flex align-items-center mb-4">
                        <div class="me-3">
                            <div class="bg-light p-3 rounded d-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                <i class="bi bi-box-seam" style="font-size: 2.5rem; color: #6c757d;"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="mb-1">{{ $produto->name }}</h5>
                            <p class="text-muted mb-0">ID: {{ $produto->id }}</p>
                            <p class="text-muted mb-0">Criado em: {{ $produto->created_at->format('d/m/Y H:i') }}</p>
                            <p class="text-muted mb-0">Última atualização: {{ $produto->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>

                    <form action="{{ route('produto.update', $produto->id) }}" method="POST" class="needs-validation" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">
                                    <i class="bi bi-tag me-1"></i> Nome do Produto <span class="text-danger">*</span>
                                </label>
                                <input type="text" id="name" name="name" class="form-control form-control-lg @error('name') is-invalid @enderror"
                                    value="{{ old('name', $produto->name) }}" required>
                                <div class="invalid-feedback">
                                    Por favor, informe o nome do produto.
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="category" class="form-label">
                                    <i class="bi bi-grid me-1"></i> Categoria <span class="text-danger">*</span>
                                </label>
                                <select id="category" name="category" class="form-select form-select-lg @error('category') is-invalid @enderror" required>
                                    <option value="" disabled>Selecione uma categoria...</option>
                                    <option value="eletronicos" @if(old('category', $produto->category) == 'eletronicos') selected @endif>Eletrônicos</option>
                                    <option value="roupas" @if(old('category', $produto->category) == 'roupas') selected @endif>Roupas</option>
                                    <option value="alimentos" @if(old('category', $produto->category) == 'alimentos') selected @endif>Alimentos</option>
                                    <option value="moveis" @if(old('category', $produto->category) == 'moveis') selected @endif>Móveis</option>
                                    <option value="outros" @if(old('category', $produto->category) == 'outros' || !$produto->category) selected @endif>Outros</option>
                                </select>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label">
                                <i class="bi bi-card-text me-1"></i> Descrição do Produto
                            </label>
                            <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror"
                                rows="3" placeholder="Descreva detalhes sobre o produto...">{{ old('description', $produto->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="price" class="form-label">
                                    <i class="bi bi-currency-dollar me-1"></i> Preço (R$) <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">R$</span>
                                    <input type="text" id="price" name="price" class="form-control form-control-lg @error('price') is-invalid @enderror"
                                        value="{{ old('price', $produto->price) }}" placeholder="0,00" required>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="stock" class="form-label">
                                    <i class="bi bi-box-seam me-1"></i> Quantidade em Estoque <span class="text-danger">*</span>
                                </label>
                                <input type="number" id="stock" name="stock" min="0"
                                    class="form-control form-control-lg @error('stock') is-invalid @enderror"
                                    value="{{ old('stock', $produto->stock) }}" required>
                                @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <div>
                                <a href="{{ route('produto.show', $produto->id) }}" class="btn btn-outline-secondary me-2">
                                    <i class="bi bi-eye me-1"></i> Visualizar
                                </a>
                                <a href="{{ route('produto.index') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-x-circle me-1"></i> Cancelar
                                </a>
                            </div>
                            <div>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-save me-1"></i> Salvar Alterações
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="card border-danger mt-4">
                    <div class="card-header bg-danger bg-opacity-10 text-danger d-flex justify-content-between align-items-center">
                        <h6 class="mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Zona de Perigo</h6>
                    </div>
                    <div class="card-body">
                        <h6 class="card-title">Excluir Produto</h6>
                        <p class="card-text text-muted small">
                            Esta ação não pode ser desfeita. Todos os dados relacionados a este produto serão permanentemente removidos do sistema.
                        </p>
                        <form action="{{ route('produto.destroy', $produto->id) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Tem certeza que deseja excluir permanentemente este produto? Esta ação não pode ser desfeita.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-trash me-1"></i> Excluir Produto
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form validation
        (function () {
            'use strict'

            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            var forms = document.querySelectorAll('.needs-validation')

            // Loop over them and prevent submission
            Array.prototype.slice.call(forms)
                .forEach(function (form) {
                    form.addEventListener('submit', function (event) {
                        if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                        }

                        form.classList.add('was-validated')
                    }, false)
                })

            // Price mask
            /* document.addEventListener('DOMContentLoaded', function() {
                const priceInput = document.getElementById('price');
                if (priceInput) {
                    priceInput.addEventListener('input', function(e) {
                        let value = e.target.value.replace(/\D/g, '');
                        value = (value / 100).toFixed(2) + '';
                        value = value.replace(".", ",");
                        value = value.replace(/(\d)(\d{3})(\,\d{2})$/g, "$1.$2$3");
                        value = value.replace(/(\d)(\d{3})(\,\d{2})$/g, "$1.$2$3");
                        value = value.replace(/(\d)(\d{3})(\,\d{2})$/g, "$1.$2$3");
                        e.target.value = value;
                    });
                }
            }); */
        })()
    </script>
</body>

</html>
