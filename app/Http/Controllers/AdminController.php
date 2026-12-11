<?php

namespace App\Http\Controllers;
use App\Models\document;
use App\Models\Réservations;
use App\Models\Sous_Location;
use App\Models\Voiture;
use App\Models\Utilisateur;
use App\Models\SubAgency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Revolution\Google\Sheets\Facades\Sheets;

class AdminController extends Controller
{
    // Auth function
    public function Login(Request $request)
    {
        try {
            $user = Utilisateur::where('email', $request->email)->first();

            if (!$user) {
                return response()->json([
                    'message' => 'Email ou mot de passe incorrect.'
                ], 401);
            }

            $passwordMatches = Hash::check($request->password, $user->password) || $request->password === $user->password;

            if (!$passwordMatches) {
                return response()->json([
                    'message' => 'Email ou mot de passe incorrect.'
                ], 401);
            }

            if ($user->status !== 'actif') {
                return response()->json([
                    'message' => 'Votre compte n\'est pas actif. Veuillez contacter l\'administrateur.'
                ], 403);
            }

            $user->last_connecte = now();
            $user->save();

            return response()->json([
                'message' => 'Connexion réussie',
                'user'    => [
                    'id'            => $user->id,
                    'name'          => $user->name,
                    'email'         => $user->email,
                    'role'          => $user->role,
                    'status'        => $user->status,
                    'last_connecte' => $user->last_connecte,
                ]
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // function cars 
public function GetCars(Request $request)
{
    try {
        $cars = Voiture::all();
        // dd($cars);

        return response()->json($cars, 200);

    } catch (\Throwable $e) {
        return response()->json([
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ], 500);
    }
}
public function AddCar(Request $request)
{
    try {

        // Vérifier si l'immatriculation existe déjà
        $exists = Voiture::where(
            'Immatriculation',
            $request->Immatriculation
        )->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Voiture already exists'
            ], 200);
        }

        $car = Voiture::create([
            'Nom_Voiture'     => $request->Nom_Voiture,
            'Annee'           => $request->Annee,
            'Couleur'         => $request->Couleur,
            'Immatriculation' => $request->Immatriculation,
            'Image'           => $request->Image,
            'Marque'          => $request->Marque,
            'carburant'       => $request->carburant,
            'Kilometrage'     => $request->Kilometrage ?? 0,
            'Transmission'    => $request->Transmission ?? 'Manuelle',
            'Statut'          => $request->Statut ?? 'Disponible',
            'Prix_Jour'       => $request->Prix_Jour,
            'Prix_Semain'     => $request->Prix_Semain,
            'Prix_Mois'       => $request->Prix_Mois,
        ]);

        return response()->json([
            'message' => 'Voiture bien ajoutée',
            'Voiture' => $car
        ], 201);

    } catch (\Throwable $e) {

        return response()->json([
            'message' => $e->getMessage()
        ], 500);
    }
}
public function UpdateCar(Request $request)
{
    try {

        $car = Voiture::find($request->id);

        if (!$car) {
            return response()->json([
                'message' => 'Voiture not found.'
            ], 404);
        }

        // Vérifier l'immatriculation
        if ($request->filled('Immatriculation')) {
            $exists = Voiture::where('Immatriculation', $request->Immatriculation)
                ->where('id', '!=', $request->id)
                ->exists();

            if ($exists) {
                return response()->json([
                    'message' => 'Immatriculation already exists.'
                ], 400);
            }
        }

        $updateData = array_filter([
            'Nom_Voiture'     => $request->Nom_Voiture,
            'Annee'           => $request->Annee,
            'Couleur'         => $request->Couleur,
            'Immatriculation' => $request->Immatriculation,
            'Image'           => $request->Image,
            'Marque'          => $request->Marque,
            'carburant'       => $request->carburant,
            'Kilometrage'     => $request->Kilometrage,
            'Transmission'    => $request->Transmission,
            'Statut'          => $request->Statut,
            'Prix_Jour'       => $request->Prix_Jour,
            'Prix_Semain'     => $request->Prix_Semain,
            'Prix_Mois'       => $request->Prix_Mois,
        ], function ($val) {
            return $val !== null;
        });

        $car->update($updateData);

        return response()->json([
            'message' => 'Voiture updated successfully.',
            'Voiture' => $car
        ], 200);

    } catch (\Throwable $e) {

        return response()->json([
            'message' => $e->getMessage()
        ], 500);
    }
}
public function DeleteCar(Request $request)
{
    try {

        $car = Voiture::find($request->id);

        if (!$car) {
            return response()->json([
                'message' => 'Voiture not found.'
            ], 404);
        }

        // Delete all associated documents (carte grise, assurance, etc.)
        $documents = document::where('Id_Voiture', $car->id)->get();
        foreach ($documents as $doc) {
            if ($doc->Fichier && \Illuminate\Support\Facades\Storage::disk('public')->exists(str_replace('storage/', '', $doc->Fichier))) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete(str_replace('storage/', '', $doc->Fichier));
            }
            $doc->delete();
        }

        $car->delete();

        return response()->json([
            'message' => 'Voiture deleted successfully.'
        ], 200);

    } catch (\Throwable $e) {

        return response()->json([
            'message' => $e->getMessage()
        ], 500);
    }
}
    // end function cars 
    // function Document 
public function GetDocumment(Request $request)
{
    try {

        $documents = Document::all();

        return response()->json($documents, 200);

    } catch (\Throwable $e) {

        return response()->json([
            'message' => $e->getMessage()
        ], 500);
    }
}
public function AddDocument(Request $request)
{
    try {

        $document = Document::create([
            'Id_Voiture'      => $request->Id_Voiture,
            'Type_Documment'  => $request->Type_Documment,
            'Début'          => $request->Début,
            'Statut'         => $request->Statut,
            'Date_expiration' => $request->Date_expiration,
            'Fichier'        => $request->Fichier,
        ]);

        return response()->json([
            'message' => 'Document ajouté avec succès',
            'Document' => $document
        ], 201);

    } catch (\Throwable $e) {

        return response()->json([
            'message' => $e->getMessage()
        ], 500);
    }
}

public function UpdateDocument(Request $request)
{
    try {

        $document = Document::find($request->id);

        if (!$document) {
            return response()->json([
                'message' => 'Document introuvable'
            ], 404);
        }

        $document->update([
            'Id_Voiture'      => $request->Id_Voiture,
            'Type_Documment'  => $request->Type_Documment,
            'Début'           => $request->Début,
            'Statut'          => $request->Statut,
            'Date_expiration' => $request->Date_expiration,
            'Fichier'         => $request->Fichier,
        ]);

        return response()->json([
            'message' => 'Document mis à jour',
            'Document' => $document
        ], 200);

    } catch (\Throwable $e) {

        return response()->json([
            'message' => $e->getMessage()
        ], 500);
    }
}
public function DeleteDocument(Request $request)
{
    try {

        $document = Document::find($request->id);

        if (!$document) {
            return response()->json([
                'message' => 'Document introuvable'
            ], 404);
        }

        $document->delete();

        return response()->json([
            'message' => 'Document supprimé avec succès'
        ], 200);

    } catch (\Throwable $e) {

        return response()->json([
            'message' => $e->getMessage()
        ], 500);
    }
}
        // end function Document 

        // function Reservation

public function GetReservation(Request $request)
{
    $reservations = Réservations::all();

    return response()->json($reservations, 200);
}
public function AddReservation(Request $request)
{
    try {
        $contratPath = null;
        if ($request->hasFile('Contrat')) {
            $contratPath = 'storage/' . $request->file('Contrat')->store('reservations', 'public');
        } elseif ($request->Contrat && !str_starts_with($request->Contrat, 'data:')) {
            $contratPath = $request->Contrat;
        }

        $photoPermisPath = null;
        if ($request->hasFile('PhotoPermis')) {
            $photoPermisPath = 'storage/' . $request->file('PhotoPermis')->store('reservations', 'public');
        } elseif ($request->PhotoPermis && !str_starts_with($request->PhotoPermis, 'data:')) {
            $photoPermisPath = $request->PhotoPermis;
        }

        $photoCinPath = null;
        if ($request->hasFile('PhotoCin')) {
            $photoCinPath = 'storage/' . $request->file('PhotoCin')->store('reservations', 'public');
        } elseif ($request->PhotoCin && !str_starts_with($request->PhotoCin, 'data:')) {
            $photoCinPath = $request->PhotoCin;
        }

        $reservation = Réservations::create([
            'Cin'             => $request->Cin,
            'NomComplet'      => $request->NomComplet,
            'Téléphone'       => $request->Téléphone,
            'Adresse'         => $request->Adresse,
            'PhotoPermis'     => $photoPermisPath,
            'PhotoCin'        => $photoCinPath,
            'Status'          => $request->Status ?? 'En attente',
            'Id_Voiture'      => $request->Id_Voiture,
            'Type_Documment'  => $request->Type_Documment,
            'Date_Début'      => $request->Date_Début,
            'Date_Fin'        => $request->Date_Fin,
            'Contrat'         => $contratPath,
        ]);

        // Mark the car as unavailable when a reservation is created
        if ($request->Id_Voiture) {
            $car = Voiture::find($request->Id_Voiture);
            if ($car) {
                $car->update(['Statut' => 'Non Disponible']);
            }
        }

        return response()->json([
            'message' => 'Réservation ajoutée avec succès',
            'Reservation' => $reservation
        ], 201);

    } catch (\Throwable $e) {

        return response()->json([
            'message' => $e->getMessage()
        ], 500);
    }
}
public function UpdateReservation(Request $request)
{
    try {

        $reservation = Réservations::find($request->id);

        if (!$reservation) {
            return response()->json([
                'message' => 'Réservation introuvable'
            ], 404);
        }

        $reservation->update([
            'Status' => $request->Status,
        ]);

        // When reservation is terminated, make the car available again
        if ($request->Status === 'Terminée' && $reservation->Id_Voiture) {
            $car = Voiture::find($reservation->Id_Voiture);
            if ($car) {
                $car->update(['Statut' => 'Disponible']);
            }
        }

        return response()->json([
            'message' => 'Statut de la réservation mis à jour avec succès',
            'Reservation' => $reservation
        ], 200);

    } catch (\Throwable $e) {

        return response()->json([
            'message' => $e->getMessage()
        ], 500);
    }
}
public function DeleteReservation(Request $request)
{
    try {

        $reservation = Réservations::find($request->id);

        if (!$reservation) {
            return response()->json([
                'message' => 'Réservation introuvable'
            ], 404);
        }

        // When deleting, restore car availability
        if ($reservation->Id_Voiture) {
            $car = Voiture::find($reservation->Id_Voiture);
            if ($car) {
                $car->update(['Statut' => 'Disponible']);
            }
        }

        $reservation->delete();

        return response()->json([
            'message' => 'Réservation supprimée avec succès'
        ], 200);

    } catch (\Throwable $e) {

        return response()->json([
            'message' => $e->getMessage()
        ], 500);
    }
}


        // end function Reservation 
        // function SousLocation
public function GetSousLocations(Request $request)
{
    return response()->json(
        Sous_Location::with('subAgency')->get(),
        200
    );
}
public function AddSousLocation(Request $request)
{
    try {

        $location = Sous_Location::create([
            'Nom_voiture'     => $request->Nom_voiture,
            'Immatriculation' => $request->Immatriculation ?: '-',
            'Date_début'      => $request->Date_début,
            'Date_fin'        => $request->Date_fin,
            'Prix_total'      => $request->Prix_total,
            'Statut'          => $request->Statut ?: 'En cours',
            'client_name'     => $request->client_name ?? $request->Nom_client,
            'client_phone'    => $request->client_phone ?? $request->Telephone_client,
            'sub_agency_id'   => $request->sub_agency_id ?: null,
        ]);

        $location->load('subAgency');

        return response()->json([
            'message' => 'Sous-location ajoutée avec succès',
            'SousLocation' => $location
        ], 201);

    } catch (\Throwable $e) {

        return response()->json([
            'message' => $e->getMessage()
        ], 500);
    }
}
public function UpdateSousLocation(Request $request)
{
    try {

        $location = Sous_Location::find($request->id);

        if (!$location) {
            return response()->json([
                'message' => 'Sous-location introuvable'
            ], 404);
        }

        $location->update([
            'Nom_voiture'     => $request->Nom_voiture ?? $location->Nom_voiture,
            'Immatriculation' => $request->Immatriculation ?? $location->Immatriculation,
            'Date_début'      => $request->Date_début ?? $location->Date_début,
            'Date_fin'        => $request->Date_fin ?? $location->Date_fin,
            'Prix_total'      => $request->Prix_total ?? $location->Prix_total,
            'Statut'          => $request->Statut ?? $location->Statut,
            'client_name'     => $request->client_name ?? $location->client_name,
            'client_phone'    => $request->client_phone ?? $location->client_phone,
            'sub_agency_id'   => $request->sub_agency_id !== null ? $request->sub_agency_id : $location->sub_agency_id,
        ]);

        $location->load('subAgency');

        return response()->json([
            'message' => 'Sous-location mise à jour',
            'SousLocation' => $location
        ], 200);

    } catch (\Throwable $e) {

        return response()->json([
            'message' => $e->getMessage()
        ], 500);
    }
}
public function DeleteSousLocation(Request $request)
{
    try {

        $location = Sous_Location::find($request->id);

        if (!$location) {
            return response()->json([
                'message' => 'Sous-location introuvable'
            ], 404);
        }

        $location->delete();

        return response()->json([
            'message' => 'Sous-location supprimée avec succès'
        ], 200);

    } catch (\Throwable $e) {

        return response()->json([
            'message' => $e->getMessage()
        ], 500);
    }
}
    // end function SousLocation 

    // --- function Utilisateurs ---
    public function GetUtilisateurs(Request $request)
    {
        try {
            $utilisateurs = Utilisateur::all();
            return response()->json($utilisateurs, 200);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function AddUtilisateur(Request $request)
    {
        try {
            $exists = Utilisateur::where('email', $request->email)->exists();
            if ($exists) {
                return response()->json(['message' => 'Email already exists'], 400);
            }

            $utilisateur = Utilisateur::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => $request->password,
                'role'     => $request->role ?? 'manager',
                'status'   => $request->status ?? 'actif',
            ]);

            return response()->json([
                'message' => 'Utilisateur ajouté avec succès',
                'user'    => $utilisateur
            ], 201);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function UpdateUtilisateur(Request $request)
    {
        try {
            $utilisateur = Utilisateur::find($request->id);
            if (!$utilisateur) {
                return response()->json(['message' => 'Utilisateur introuvable'], 404);
            }

            if ($request->filled('email')) {
                $exists = Utilisateur::where('email', $request->email)
                    ->where('id', '!=', $request->id)
                    ->exists();
                if ($exists) {
                    return response()->json(['message' => 'Email already exists.'], 400);
                }
            }

            $updateData = array_filter([
                'name'     => $request->name,
                'email'    => $request->email,
                'role'     => $request->role,
                'status'   => $request->status,
            ], function ($val) {
                return $val !== null;
            });

            if ($request->filled('password')) {
                $updateData['password'] = $request->password;
            }

            $utilisateur->update($updateData);

            return response()->json([
                'message' => 'Utilisateur mis à jour',
                'user'    => $utilisateur
            ], 200);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function DeleteUtilisateur(Request $request)
    {
        try {
            $utilisateur = Utilisateur::find($request->id);
            if (!$utilisateur) {
                return response()->json(['message' => 'Utilisateur introuvable'], 404);
            }

            $utilisateur->delete();

            return response()->json([
                'message' => 'Utilisateur supprimé avec succès'
            ], 200);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    // --- function Sub-Agencies ---
    public function GetSubAgencies(Request $request)
    {
        try {
            return response()->json(SubAgency::all(), 200);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function AddSubAgency(Request $request)
    {
        try {
            $agency = SubAgency::create([
                'name'      => $request->name,
                'adresse'   => $request->adresse,
                'telephone' => $request->telephone,
            ]);

            return response()->json([
                'message'   => 'Sous-agence ajoutée avec succès',
                'SubAgency' => $agency,
            ], 201);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function UpdateSubAgency(Request $request)
    {
        try {
            $agency = SubAgency::find($request->id);
            if (!$agency) {
                return response()->json(['message' => 'Sous-agence introuvable'], 404);
            }

            $agency->update([
                'name'      => $request->name ?? $agency->name,
                'adresse'   => $request->adresse ?? $agency->adresse,
                'telephone' => $request->telephone ?? $agency->telephone,
            ]);

            return response()->json([
                'message'   => 'Sous-agence mise à jour',
                'SubAgency' => $agency,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function DeleteSubAgency(Request $request)
    {
        try {
            $agency = SubAgency::find($request->id);
            if (!$agency) {
                return response()->json(['message' => 'Sous-agence introuvable'], 404);
            }

            $agency->delete();

            return response()->json([
                'message' => 'Sous-agence supprimée avec succès'
            ], 200);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
}
