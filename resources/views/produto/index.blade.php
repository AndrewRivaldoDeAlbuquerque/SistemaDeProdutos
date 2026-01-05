<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sistema de Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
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
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
        }

        .table th {
            font-weight: 600;
            border-top: none;
            background-color: #f8f9fa;
        }

        .action-btn {
            padding: 4px 10px;
            margin: 0 3px;
            border-radius: 4px;
            font-size: 0.9rem;
        }

        .btn-edit {
            background-color: #4cc9f0;
            color: white;
        }

        .btn-delete {
            background-color: #f72585;
            color: white;
            border: none;
        }

        .page-header {
            background: linear-gradient(135deg, #4361ee 0%, #3f37c9 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            border-radius: 10px;
        }
    </style>
</head>

<body>
    <div class="container py-4">
        <div class="page-header mb-4">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h3 mb-0">Listagem de Produtos</h1>
                    <a href="{{ route('produto.create') }}" class="btn btn-light">
                        <i class="bi bi-plus-circle me-2"></i>Novo Produto
                    </a>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="py-3">Produto</th>
                            <th class="py-3">Descrição</th>
                            <th class="py-3 text-center">Estoque</th>
                            <th class="py-3 text-end">Preço</th>
                            <th class="py-3">Categoria</th>
                            <th class="py-3 text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($produtos as $produto)
                            <tr>
                                <td class="py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                            <i class="bi bi-box-seam text-primary"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ $produto->name }}</h6>
                                            <small class="text-muted">ID: {{ $produto->id }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3">{{ Str::limit($produto->description, 50) }}</td>
                                <td class="text-center py-3">
                                    <span
                                        class="badge bg-{{ $produto->stock > 0 ? 'success' : 'danger' }} bg-opacity-10 text-{{ $produto->stock > 0 ? 'success' : 'danger' }}">
                                        {{ $produto->stock }} unid.
                                    </span>
                                </td>
                                <td class="text-end py-3 fw-bold">R$ {{ number_format($produto->price, 2, ',', '.') }}
                                </td>
                                <td class="py-3">
                                    @php
                                        $categoryColors = [
                                            'eletronicos' => 'primary',
                                            'roupas' => 'info',
                                            'alimentos' => 'success',
                                            'moveis' => 'warning',
                                            'outros' => 'secondary',
                                        ];
                                        $categoryIcons = [
                                            'eletronicos' => 'tv',
                                            'roupas' => 'tshirt',
                                            'alimentos' => 'cup-hot',
                                            'moveis' => 'lamp',
                                            'outros' => 'box',
                                        ];
                                        $categoryNames = [
                                            'eletronicos' => 'Eletrônicos',
                                            'roupas' => 'Roupas',
                                            'alimentos' => 'Alimentos',
                                            'moveis' => 'Móveis',
                                            'outros' => 'Outros',
                                        ];
                                        $category = $produto->category ?? 'outros';
                                    @endphp
                                    <span
                                        class="badge bg-{{ $categoryColors[$category] ?? 'secondary' }} bg-opacity-10 text-{{ $categoryColors[$category] ?? 'secondary' }}">
                                        <i class="bi bi-{{ $categoryIcons[$category] ?? 'box' }} me-1"></i>
                                        {{ $categoryNames[$category] ?? 'Outros' }}
                                    </span>
                                </td>
                                <td class="text-center py-3">
                                    <div class="d-flex justify-content-center">
                                        <a href="{{ route('produto.edit', $produto->id) }}"
                                            class="btn btn-sm btn-edit action-btn me-2" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('produto.destroy', $produto->id) }}" method="POST"
                                            {{-- onsubmit="return confirm('Tem certeza que deseja excluir este produto?')" --}}>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-delete action-btn"
                                                title="Excluir">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                            <!-- Modal de confirmação de exclusão -->
                                            <div class="modal fade" id="deleteModal-{{ $produto->id }}" tabindex="-1"
                                                aria-labelledby="deleteModalLabel-{{ $produto->id }}"
                                                aria-hidden="true"
                                                data-bs-backdrop="static" data-bs-keyboard="false"
                                                >
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"
                                                                id="deleteModalLabel-{{ $produto->id }}">Confirmar
                                                                exclusão</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Fechar"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            Tem certeza que deseja excluir o produto
                                                            "<strong>{{ $produto->name }}</strong>"?
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Cancelar</button>
                                                            <button type="button" class="btn btn-danger"
                                                                id="confirmDeleteBtn-{{ $produto->id }}">Excluir</button>
                                                        </div>
                                                        {{-- <script>
                                                            (function() {
                                                                const scriptEl = document.currentScript;
                                                                const form = scriptEl ? scriptEl.closest('form') : null;
                                                                if (!form || form.tagName !== 'FORM') return;
                                                                // Remover confirmação inline e evitar submissão direta
                                                                form.removeAttribute('onsubmit');
                                                                const submitBtn = form.querySelector('button[type="submit"]');
                                                                if (!submitBtn) return;
                                                                submitBtn.type = 'button';
                                                                submitBtn.setAttribute('data-bs-toggle', 'modal');
                                                                submitBtn.setAttribute('data-bs-target', '#deleteModal-{{ $produto->id }}');

                                                                const confirmBtn = document.getElementById('confirmDeleteBtn-{{ $produto->id }}');
                                                                if (!confirmBtn) return;
                                                                confirmBtn.addEventListener('click', function() {
                                                                    const modalEl = document.getElementById('deleteModal-{{ $produto->id }}');
                                                                    const bsModal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                                                                    bsModal.hide();
                                                                    form.submit();
                                                                });
                                                            })
                                                            ();
                                                        </script> --}}
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($produto->count() == 0)
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bi bi-inbox" style="font-size: 3rem; color: #dee2e6;"></i>
                    </div>
                    <h5 class="text-muted">Nenhum produto cadastrado</h5>
                    <p class="text-muted">Clique no botão "Novo Produto" para começar</p>
                </div>
            @endif

            {{--   @if ($produto->hasPages())
            <div class="mt-4">
                {{ $produto->links() }}
            </div>
            @endif --}}

        </div>
    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        console.log($produto);

        // Auto-dismiss alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.modal');
            alerts.forEach(modal => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.modal(modal);
                    bsModal.close();
                }, 5000);
            });
        });
    </script>
</body>

</html>
