<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PropertyController extends Controller
{
    /**
     * Display a listing of properties with search and filtering.
     */
    public function index(Request $request)
    {
        $query = Property::withCount('gallery');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('property_code', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by price range
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }

        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        $properties = $query->with('gallery')->latest()->paginate(10)->withQueryString();

        return view('properties.index', compact('properties'));
    }

    /**
     * Show the form for creating a new property.
     */
    public function create()
    {
        return view('properties.create');
    }

    /**
     * Store a newly created property in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:House,Apartment,Villa,Commercial Building,Land',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'size' => 'nullable|numeric|min:0',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        // Auto-generate property code
        $validated['property_code'] = 'PROP-' . strtoupper(Str::random(8));
        $validated['status'] = 'Available';

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('properties', 'public');
            $validated['image'] = basename($imagePath);
        }

        $property = Property::create($validated);

        // Handle gallery images
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $index => $image) {
                $path = $image->store('property_gallery', 'public');
                PropertyImage::create([
                    'property_id' => $property->property_id,
                    'image' => basename($path),
                    'sort_order' => $index,
                ]);
            }
        }

        return redirect()->route('properties.index')
            ->with('success', 'Property created successfully.');
    }

    /**
     * Display the specified property.
     */
    public function show(Property $property)
    {
        $property->load(['transactions.client', 'gallery']);

        // Default Kigali coordinates if not set
        $defaultLat = -1.9706;
        $defaultLng = 30.1044;

        return view('properties.show', compact('property', 'defaultLat', 'defaultLng'));
    }

    /**
     * Show the form for editing the specified property.
     */
    public function edit(Property $property)
    {
        $property->load('gallery');
        return view('properties.edit', compact('property'));
    }

    /**
     * Update the specified property in storage.
     */
    public function update(Request $request, Property $property)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:House,Apartment,Villa,Commercial Building,Land',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'size' => 'nullable|numeric|min:0',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            if ($property->image) {
                Storage::disk('public')->delete('properties/' . $property->image);
            }
            $imagePath = $request->file('image')->store('properties', 'public');
            $validated['image'] = basename($imagePath);
        }

        $property->update($validated);

        return redirect()->route('properties.index')
            ->with('success', 'Property updated successfully.');
    }

    /**
     * Remove the specified property from storage.
     */
    public function destroy(Property $property)
    {
        // Delete associated image
        if ($property->image) {
            Storage::disk('public')->delete('properties/' . $property->image);
        }

        // Delete gallery images
        foreach ($property->gallery as $galleryImage) {
            Storage::disk('public')->delete('property_gallery/' . $galleryImage->image);
            $galleryImage->delete();
        }

        $property->delete();

        return redirect()->route('properties.index')
            ->with('success', 'Property deleted successfully.');
    }

    /**
     * Upload a gallery image for a property via AJAX (Dropzone).
     */
    public function uploadGallery(Request $request, Property $property)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $maxOrder = PropertyImage::where('property_id', $property->property_id)->max('sort_order') ?? 0;

        $path = $request->file('file')->store('property_gallery', 'public');
        $image = PropertyImage::create([
            'property_id' => $property->property_id,
            'image' => basename($path),
            'sort_order' => $maxOrder + 1,
        ]);

        return response()->json([
            'success' => true,
            'image' => [
                'id' => $image->id,
                'url' => $image->image_url,
            ]
        ]);
    }

    /**
     * Remove a gallery image.
     */
    public function deleteGallery(Property $property, PropertyImage $image)
    {
        if ($image->property_id !== $property->property_id) {
            return response()->json(['success' => false], 403);
        }

        Storage::disk('public')->delete('property_gallery/' . $image->image);
        $image->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Search properties via AJAX.
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        $properties = Property::where('title', 'like', "%{$query}%")
            ->orWhere('property_code', 'like', "%{$query}%")
            ->orWhere('location', 'like', "%{$query}%")
            ->limit(10)
            ->get();

        return response()->json($properties);
    }

    /**
     * Get all properties as GeoJSON for map display.
     */
    public function mapData()
    {
        $properties = Property::whereNotNull('latitude')->whereNotNull('longitude')->get();

        $features = $properties->map(function ($property) {
            return [
                'type' => 'Feature',
                'geometry' => [
                    'type' => 'Point',
                    'coordinates' => [(float) $property->longitude, (float) $property->latitude],
                ],
                'properties' => [
                    'id' => $property->property_id,
                    'title' => $property->title,
                    'price' => $property->formatted_price,
                    'status' => $property->status,
                    'type' => $property->type,
                    'image' => $property->primary_image,
                    'url' => route('properties.show', $property),
                ]
            ];
        });

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features,
        ]);
    }
}
