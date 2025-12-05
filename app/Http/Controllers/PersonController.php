<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Person;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * @OA\Tag(
 *     name="People",
 *     description="People API"
 * )
 */
class PersonController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/people",
     *     summary="List People",
     *     tags={"People"},
     *     @OA\Parameter(
     *         name="min_age",
     *         in="query",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="max_age",
     *         in="query",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="location",
     *         in="query",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(response=200, description="OK")
     * )
     */
    public function index(Request $request)
    {
        $query = Person::query();

        if ($request->filled('min_age')) {
            $query->where('age', '>=', (int)$request->min_age);
        }
        if ($request->filled('max_age')) {
            $query->where('age', '<=', (int)$request->max_age);
        }
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        $current = $request->attributes->get('current_person');
        if ($current) {
            $query->where('id', '!=', $current->id);
        }

        $perPage = (int) $request->get('per_page', 10);

        return response()->json(
            $query->orderBy('created_at', 'desc')->paginate($perPage)
        );
    }

    /**
     * @OA\Post(
     *     path="/api/people",
     *     summary="Create a new person",
     *     tags={"People"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 required={"name", "age"},
     *                 @OA\Property(property="name", type="string"),
     *                 @OA\Property(property="age", type="integer"),
     *                 @OA\Property(property="location", type="string"),
     *                 @OA\Property(property="bio", type="string"),
     *                 @OA\Property(
     *                     property="pictures[]",
     *                     type="array",
     *                     @OA\Items(type="string", format="binary")
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response=201, description="Created")
     * )
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:13|max:120',
            'location' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'pictures.*' => 'nullable|image|max:5120'
        ]);

        $picturesUrls = [];
        if ($request->hasFile('pictures')) {
            foreach ($request->file('pictures') as $file) {
                $path = $file->store('people', 'public');
                $picturesUrls[] = Storage::url($path);
            }
        }

        $person = Person::create([
            'name' => $data['name'],
            'age' => $data['age'],
            'location' => $data['location'] ?? null,
            'bio' => $data['bio'] ?? null,
            'pictures' => $picturesUrls,
        ]);

        return response()->json($person, 201);
    }

    /**
     * @OA\Get(
     *     path="/api/people/{id}",
     *     summary="Get single person",
     *     tags={"People"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="OK"),
     *     @OA\Response(response=404, description="Not Found")
     * )
     */
    public function show(Person $person)
    {
        return response()->json($person);
    }

    /**
     * @OA\Post(
     *     path="/api/people/{id}/like",
     *     summary="Like a person",
     *     tags={"People"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Liked"),
     *     @OA\Response(response=400, description="Cannot like yourself")
     * )
     */
    public function like(Request $request, Person $id)
    {
        $current = $request->attributes->get('current_person');

        if ($current->id === $id->id) {
            return response()->json(['message' => 'Cannot like yourself.'], 400);
        }

        $like = Like::updateOrCreate(
            ['liker_person_id' => $current->id, 'liked_person_id' => $id->id],
            ['type' => 'like']
        );

        return response()->json(['message' => 'Liked', 'data' => $like]);
    }

    /**
     * @OA\Post(
     *     path="/api/people/{id}/dislike",
     *     summary="Dislike a person",
     *     tags={"People"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Disliked"),
     *     @OA\Response(response=400, description="Cannot dislike yourself")
     * )
     */
    public function dislike(Request $request, Person $id)
    {
        $current = $request->attributes->get('current_person');

        if ($current->id === $id->id) {
            return response()->json(['message' => 'Cannot dislike yourself.'], 400);
        }

        $like = Like::updateOrCreate(
            ['liker_person_id' => $current->id, 'liked_person_id' => $id->id],
            ['type' => 'dislike']
        );

        return response()->json(['message' => 'Disliked', 'data' => $like]);
    }

    /**
     * @OA\Get(
     *     path="/api/me/liked",
     *     summary="List of people current user liked",
     *     tags={"People"},
     *     @OA\Response(response=200, description="OK")
     * )
     */
    public function myLiked(Request $request)
    {
        $current = $request->attributes->get('current_person');

        $liked = Like::where('liker_person_id', $current->id)
            ->where('type', 'like')
            ->with('liked')
            ->paginate((int)$request->get('per_page', 10));

        $result = $liked->through(function ($item) {
            return $item->liked;
        });

        return response()->json([
            'data' => $result->items(),
            'meta' => [
                'current_page' => $liked->currentPage(),
                'per_page' => $liked->perPage(),
                'total' => $liked->total(),
            ],
        ]);
    }
}
