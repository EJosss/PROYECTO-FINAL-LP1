@props(['paginator'])

@if ($paginator->hasPages())
    <nav class="catalog-pagination" role="navigation" aria-label="Paginación de propiedades">
        <button
            type="button"
            class="catalog-pagination__btn"
            wire:click="previousPage"
            wire:loading.attr="disabled"
            @disabled($paginator->onFirstPage())
        >
            ← Anterior
        </button>

        <span class="catalog-pagination__info">
            Página {{ $paginator->currentPage() }} de {{ $paginator->lastPage() }}
            ({{ $paginator->total() }} {{ $paginator->total() === 1 ? 'propiedad' : 'propiedades' }})
        </span>

        <button
            type="button"
            class="catalog-pagination__btn"
            wire:click="nextPage"
            wire:loading.attr="disabled"
            @disabled(! $paginator->hasMorePages())
        >
            Siguiente →
        </button>
    </nav>
@endif
