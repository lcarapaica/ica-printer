<?php

namespace App\Controller;

use App\Entity\Request as RequestEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\RequestRepository;
use Symfony\Component\Serializer\Encoder\JsonEncode;
use Symfony\Component\HttpFoundation\Request;

class RequestsController extends AbstractController
{
    /**
     * @Route("/requests", name="list_requests", methods={"GET"})
     */
    public function list(RequestRepository $requestRepository): JsonResponse //returns all requests
    {
        return $this->json($requestRepository->listAll()); //get a json response on all the items in the printer list
    }

    /**
     * @Route("/requests/{id}", name="list_request", methods={"GET"})
     */
    public function show(int $id, RequestRepository $requestRepository): JsonResponse //returns one request
    {
        //$id = $request->query->get('id'); //DO NOT USE, this is not needed due to the API taking over the URL
        $data = $requestRepository->listOne($id); //obtains the formatted php array of the requested row
        if (!$data) {
            return $this->json(['Error' => 'Request not Found'], 404); //if data is returned as null, print an error
        }
        return $this->json($data); //encodes the php array into a json
    }

    /**
     * @Route("/requests", name="add_request", methods={"POST"})
     */
    public function create(Request $request, RequestRepository $requestRepository): JsonResponse //creates a request
    {
        $rawdata = $request->getContent(); //brings over the raw text from the json request
        $data = json_decode($rawdata, true); //turns the raw text into a php array

        $response = $requestRepository->create($data); //adds the request into the database

        return $this->json(['status' => 'Success', 'message' => 'Request Added into the List', 'data' => $response], 201); //returns a successful message in json
    }

    /**
     * @Route("/requests/{id}", name="update_request", methods={"PUT"})
     */
    public function update(Request $request, int $id, RequestRepository $requestRepository): JsonResponse //updates a request
    {
        $content = $requestRepository->find($id); //populate an object with the row

        if (!$content) { // Check if the request exists
            return $this->json(['Error' => 'The request does not exist']);
        }

        $rawdata = $request->getContent(); //brings over the raw text from the json request
        $data = json_decode($rawdata, true); //turns the raw text into a php array

        if (!$data) { // If the request was empty throw an error
            return $this->json(['Error' => 'Empty JSON payload']);
        }

        $response = $requestRepository->update($data, $content);

        return $this->json(['status' => 'Success', 'message' => 'Rquest updated', 'data' => $response], 201); //returns a successful message in json
    }

    /**
     * @Route("/requests/{id}", name="delete_request", methods={"DELETE"})
     */
    public function delete(int $id, RequestRepository $requestRepository): JsonResponse //deletes a request
    {
        $data = $requestRepository->deleteOne($id); //attempts to delete the request
        if (!$data) {
            return $this->json(['Error' => 'Request not Found'], 404); //if data is returned as null, print an error
        }
        return $this->json(['status' => 'Success', 'message' => 'Request deleted from the list'], 200); //returns a successful message in json
    }
}
