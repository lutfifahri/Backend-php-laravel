<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Person;
use App\Models\Like;

class PeopleSeeder extends Seeder
{
    public function run()
    {
        Person::factory()->count(200)->create()->each(function ($person) {
            // optionally create likes to random persons
        });

        // Create some specific users for testing
        $alice = Person::create(['name' => 'Alice', 'age' => 25, 'location' => 'Jakarta', 'pictures' => []]);
        $bob = Person::create(['name' => 'Bob', 'age' => 28, 'location' => 'Bandung', 'pictures' => []]);

        // create likes: many people like Alice to simulate > 50 likes
        $others = Person::where('id', '!=', $alice->id)->take(60)->get();
        foreach ($others as $o) {
            Like::create(['liker_person_id' => $o->id, 'liked_person_id' => $alice->id, 'type' => 'like']);
        }
    }
}
