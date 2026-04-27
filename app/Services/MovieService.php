<?php

namespace App\Services;

use App\Models\Movie;
use App\Repositories\CategoryRepositoryInterface;
use App\Repositories\MovieRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MovieService
{
    public function __construct(
        private readonly MovieRepositoryInterface $movieRepository,
        private readonly CategoryRepositoryInterface $categoryRepository
    ) {
    }

    public function getHomepageMovies(?string $search, array $queryParams = []): LengthAwarePaginator
    {
        $movies = $this->movieRepository->paginateHomepage($search, 6);
        $movies->appends($queryParams);

        return $movies;
    }

    public function getMovieDetail(string $id): Movie
    {
        return $this->movieRepository->findDetailById($id);
    }

    public function getMoviesData(): LengthAwarePaginator
    {
        return $this->movieRepository->paginateData(10);
    }

    public function getMovieForEdit(string $id): Movie
    {
        return $this->movieRepository->findById($id);
    }

    public function getAllCategories(): Collection
    {
        return $this->categoryRepository->all();
    }

    public function createMovie(array $validatedData, UploadedFile $coverImage): void
    {
        $fileName = $this->storeCoverImage($coverImage);

        $moviePayload = collect($validatedData)->except('foto_sampul')->all();
        $moviePayload['foto_sampul'] = $fileName;

        $this->movieRepository->create($moviePayload);
    }

    public function updateMovie(string $id, array $validatedData, ?UploadedFile $coverImage = null): void
    {
        $movie = $this->movieRepository->findById($id);
        $moviePayload = collect($validatedData)->except('foto_sampul')->all();

        if ($coverImage) {
            $fileName = $this->storeCoverImage($coverImage);
            $this->deleteCoverImage($movie->foto_sampul);
            $moviePayload['foto_sampul'] = $fileName;
        }

        $this->movieRepository->update($movie, $moviePayload);
    }

    public function deleteMovie(string $id): void
    {
        $movie = $this->movieRepository->findById($id);
        $this->deleteCoverImage($movie->foto_sampul);
        $this->movieRepository->delete($movie);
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
