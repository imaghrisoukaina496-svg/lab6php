<?php

namespace App\Controller;

use App\Dto\EtudiantCreateDTO;
use App\Dto\EtudiantUpdateDTO;
use App\Dto\FiliereCreateDTO;
use App\Exception\BusinessException;
use App\Service\EtudiantService;
use App\Service\FiliereService;

class AppController
{
    private $filiereService;
    private $etudiantService;

    public function __construct(FiliereService $filiereService, EtudiantService $etudiantService)
    {
        $this->filiereService = $filiereService;
        $this->etudiantService = $etudiantService;
    }

    public function handle(array $request)
    {
        $action = isset($request['action']) ? (string)$request['action'] : '';

        try {
            if ($action === '') {
                return new Response(false, null, 'action manquante');
            }

            switch ($action) {

                case 'create_filiere':
                    $dto = new FiliereCreateDTO(
                        isset($request['code']) ? (string)$request['code'] : '',
                        isset($request['libelle']) ? (string)$request['libelle'] : ''
                    );
                    $id = $this->filiereService->createFiliere($dto);
                    return new Response(true, array('id' => $id));

                case 'delete_filiere':
                    $id = isset($request['id']) ? (int)$request['id'] : 0;
                    $ok = $this->filiereService->deleteFiliere($id);
                    return new Response(true, array('deleted' => $ok));

                case 'create_etudiant':
                    $dto = new EtudiantCreateDTO(
                        isset($request['cne']) ? (string)$request['cne'] : '',
                        isset($request['nom']) ? (string)$request['nom'] : '',
                        isset($request['prenom']) ? (string)$request['prenom'] : '',
                        isset($request['email']) ? (string)$request['email'] : '',
                        isset($request['filiere_id']) ? (int)$request['filiere_id'] : 0
                    );
                    $id = $this->etudiantService->create($dto);
                    return new Response(true, array('id' => $id));

                case 'update_etudiant':
                    $dto = new EtudiantUpdateDTO(
                        isset($request['id']) ? (int)$request['id'] : 0,
                        isset($request['nom']) ? (string)$request['nom'] : '',
                        isset($request['prenom']) ? (string)$request['prenom'] : '',
                        isset($request['email']) ? (string)$request['email'] : '',
                        isset($request['filiere_id']) ? (int)$request['filiere_id'] : 0
                    );
                    $ok = $this->etudiantService->update($dto);
                    return new Response(true, array('updated' => $ok));

                case 'create_filiere_then_student':
                    $fDto = new FiliereCreateDTO(
                        isset($request['code']) ? (string)$request['code'] : '',
                        isset($request['libelle']) ? (string)$request['libelle'] : ''
                    );

                    $eDto = new EtudiantCreateDTO(
                        isset($request['cne']) ? (string)$request['cne'] : '',
                        isset($request['nom']) ? (string)$request['nom'] : '',
                        isset($request['prenom']) ? (string)$request['prenom'] : '',
                        isset($request['email']) ? (string)$request['email'] : '',
                        0
                    );

                    $ids = $this->etudiantService->createFiliereThenStudentTransaction($fDto, $eDto);
                    return new Response(true, $ids);

                default:
                    return new Response(false, null, 'action inconnue: ' . $action);
            }

        } catch (BusinessException $e) {
            return new Response(false, null, 'business_error: ' . $e->getMessage());
        } catch (\PDOException $e) {
            return new Response(false, null, 'pdo_error: ' . $e->getMessage());
        } catch (\Exception $e) { // PHP 5: pas de Throwable
            return new Response(false, null, 'unexpected_error: ' . $e->getMessage());
        }
    }
}