<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Movie;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MovieService
{
    public function getHomepageMovies(?string $search, array $queryParams = []): LengthAwarePaginator
    {
        $query = Movie::with('category')->latest();

        if ($search) {
            $query->where(function ($movieQuery) use ($search) {
                $movieQuery->where('judul', 'like', '%' . $search . '%')
                    ->orWhere('sinopsis', 'like', '%' . $search . '%');
            });
        }

        $movies = $query->paginate(6);
        $movies->appends($queryParams);

        return $movies;
    }

    public function getMovieDetail(string $id): Movie
    {
        return Movie::with('category')->findOrFail($id);
    }

    public function getMoviesData(): LengthAwarePaginator
    {
        return Movie::with('category')->latest()->paginate(10);
    }

    public function getMovieForEdit(string $id): Movie
    {
        return Movie::findOrFail($id);
    }

    public function getAllCategories(): Collection
    {
        return Category::all();
    }

    public function createMovie(array $validatedData, UploadedFile $coverImage): void
    {
        $fileName = $this->storeCoverImage($coverImage);

        $moviePayload = collect($validatedData)->except('foto_sampul')->all();
        $moviePayload['foto_sampul'] = $fileName;

        Movie::create($moviePayload);
    }

    public function updateMovie(string $id, array $validatedData, ?UploadedFile $coverImage = null): void
    {
        $movie = Movie::findOrFail($id);
        $moviePayload = collect($validatedData)->except('foto_sampul')->all();

        if ($coverImage) {
            $fileName = $this->storeCoverImage($coverImage);
            $this->deleteCoverImage($movie->foto_sampul);
            $moviePayload['foto_sampul'] = $fileName;
        }

        $movie->update($moviePayload);
    }

    public function deleteMovie(Movie $movie): void
    {
        $this->deleteCoverImage($movie->foto_sampul);
        $movie->delete();
    }

    private function storeCoverImage(UploadedFile $coverImage): string
    {
        $fileName = Str::uuid()->toString() . '.' . $coverImage->getClientOriginalExtension();
        $coverImage->move(public_path('images'), $fileName);

        return $fileName;
    }

    private function deleteCoverImage(?string $fileName): void
    {
        if (!$fileName) {
            return;
        }

        $imagePath = public_path('images/' . $fileName);

        if (File::exists($imagePath)) {
            File::delete($imagePath);
        }
    }
}
