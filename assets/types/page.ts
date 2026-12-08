// Mirrors App\Application\DTO\PageDTO.
export interface Page<T> {
    items: T[];
    page: number;
    limit: number;
    total: number;
}

// Mirrors App\Application\DTO\PaginatedPayloadDTO: a page holds at most 50 items.
export interface PaginationCriteria {
    page?: number;
    limit?: number;
}
