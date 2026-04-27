<?php

namespace App\Repositories;

use App\Models\Movie;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface MovieRepositoryInterface
{
    public function paginateHomepage(?string $search, int $perPage = 6): LengthAwarePaginator;

    public function paginateData(int $perPage = 10): LengthAwarePaginator;

    public function findDetailById(string $id): Movie;

    public function findById(string $id): Movie;

    public function create(array $payload): Movie;

    public function update(Movie $movie, array $payload): bool;

    public function delete(Movie $movie): bool;
}
