<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMovieRequest;
use App\Http\Requests\UpdateMovieRequest;
use App\Models\Movie;
use App\Services\MovieService;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function __construct(private readonly MovieService $movieService)
    {
    }

    public function index(Request $request)
    {
        $movies = $this->movieService->getHomepageMovies($request->query('search'), $request->query());

        return view('homepage', compact('movies'));
    }

    public function detail(string $id)
    {
        $movie = $this->movieService->getMovieDetail($id);

        return view('detail', compact('movie'));
    }

    public function create()
    {
        $categories = $this->movieService->getAllCategories();

        return view('input', compact('categories'));
    }

    public function store(StoreMovieRequest $request)
    {
        $this->movieService->createMovie($request->validated(), $request->file('foto_sampul'));

        return redirect('/')->with('success', 'Data berhasil disimpan');
    }

    public function data()
    {
        $movies = $this->movieService->getMoviesData();

        return view('data-movies', compact('movies'));
    }

    public function form_edit(string $id)
    {
        $movie = $this->movieService->getMovieForEdit($id);
        $categories = $this->movieService->getAllCategories();

        return view('form-edit', compact('movie', 'categories'));
    }

    public function update(UpdateMovieRequest $request, string $movie)
    {
        $this->movieService->updateMovie($movie, $request->validated(), $request->file('foto_sampul'));

        return redirect('/movies/data')->with('success', 'Data berhasil diperbarui');
    }

    public function delete(Movie $movie)
    {
        $this->movieService->deleteMovie($movie);

        return redirect('/movies/data')->with('success', 'Data berhasil dihapus');
    }
}
