<?php
namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\PortfolioImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortfolioImageController extends Controller
{
    public function store(Request $request, Artist $artist)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'title' => 'nullable|string|max:255',
        ]);

        $path = $request->file('image')->store('portfolios', 'public');

        $artist->portfolioImages()->create([
            'image_path' => $path,
            'title' => $request->title,
        ]);

        return back()->with('success', 'Image uploaded successfully.');
    }

    public function destroy(PortfolioImage $image)
    {
        // Optional: Check for authorization here (e.g., only the artist or admin can delete)
        Storage::disk('public')->delete($image->image_path);
        $image->delete();
        return back()->with('success', 'Image deleted successfully.');
    }
}