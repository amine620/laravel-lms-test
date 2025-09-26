<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse; // Correct import

class TrainerController extends Controller
{
        public function index(): JsonResponse
    {
        // Mock data using User model structure
        $mockTrainers = collect([
            new User([
                'id' => 1,
                'nom' => 'Benadra',
                'prenom' => 'Zaid',
                'email' => 'contact.benadra@gmail.com',
                'telephone' => '+212708040447',
                'formations' => '4 Formation',
                'dateInscription' => '10-08-2025',
                'avatar' => 'Z',
            ]),
            new User([
                'id' => 2,
                'nom' => 'Alami',
                'prenom' => 'Sara',
                'email' => 'sara.alami@gmail.com',
                'telephone' => '+212608123456',
                'formations' => '2 Formation',
                'dateInscription' => '15-07-2025',
                'avatar' => 'S',
            ]),
            new User([
                'id' => 3,
                'nom' => 'Benali',
                'prenom' => 'Ahmed',
                'email' => 'ahmed.benali@gmail.com',
                'telephone' => '+212707654321',
                'formations' => '6 Formation',
                'dateInscription' => '20-06-2025',
                'avatar' => 'A',
            ]),
            new User([
                'id' => 4,
                'nom' => 'Tazi',
                'prenom' => 'Fatima',
                'email' => 'fatima.tazi@gmail.com',
                'telephone' => '+212609876543',
                'formations' => '3 Formation',
                'dateInscription' => '05-09-2025',
                'avatar' => 'F',
            ]),
            new User([
                'id' => 5,
                'nom' => 'Idrissi',
                'prenom' => 'Omar',
                'email' => 'omar.idrissi@gmail.com',
                'telephone' => '+212701234567',
                'formations' => '5 Formation',
                'dateInscription' => '12-08-2025',
                'avatar' => 'O',
            ]),
            new User([
                'id' => 6,
                'nom' => 'Chakir',
                'prenom' => 'Laila',
                'email' => 'laila.chakir@gmail.com',
                'telephone' => '+212605432109',
                'formations' => '1 Formation',
                'dateInscription' => '25-07-2025',
                'avatar' => 'L',
            ]),
        ]);

        return response()->json($mockTrainers);
    }
}
