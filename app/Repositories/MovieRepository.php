<?php

namespace App\Repositories;

use App\Interfaces\MovieRepositoryInterface;
use App\Models\Movie;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MovieRepository implements MovieRepositoryInterface
{
    public function paginateHomepage(?string $search, int $perPage = 6): LengthAwarePaginator
    {
        $query = Movie::with('category')->latest();

        if ($search) {
            $query->where(function ($movieQuery) use ($search) {
                $movieQuery->where('judul', 'like', '%' . $search . '%')
                    ->orWhere('sinopsis', 'like', '%' . $search . '%');
            });
        }

        return $query->paginate($perPage);
    }

    public function paginateData(int $perPage = 10): LengthAwarePaginator
    {
        return Movie::with('category')->latest()->paginate($perPage);
    }

    public function findDetailById(string $id): Movie
    {
        return Movie::with('category')->findOrFail($id);
    }

    public function findById(string $id): Movie
    {
        return Movie::findOrFail($id);
    }

    public function create(array $payload): Movie
    {
        return Movie::create($payload);
    }

    public function update(Movie $movie, array $payload): bool
    {
        return $movie->update($payload);
    }

    public function delete(Movie $movie): bool
    {
        return (bool) $movie->delete();
    }
}
