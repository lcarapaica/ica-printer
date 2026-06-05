<?php

namespace App\Repository;

use App\Entity\Request as RequestEntity;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\JsonResponse;

/**
 * @extends ServiceEntityRepository<RequestEntity>
 *
 * @method RequestEntity|null find($id, $lockMode = null, $lockVersion = null)
 * @method RequestEntity|null findOneBy(array $criteria, array $orderBy = null)
 * @method RequestEntity[]    findAll()
 * @method RequestEntity[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class RequestRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, RequestEntity::class);
    }
    public function listAll() //lists all the requests and attributes
    {
        $requestList = $this->findAll(); //get request as a long string
        $data = []; //declare and empty array

        foreach ($requestList as $request) { //assign the attributes in the request objecto to the array key - value pairs needed
            $requestArray = [
                'id' => $request->getId(),
                'header' => $request->getHeader(),
                'body' => $request->getBody(),
                'registeredAt' => $request->getRegisteredAt() ? $request->getRegisteredAt()->format('Y-m-d H:i:s') : null, //terciary operator to indicate that if it exists, then set the format, if it doesn't it's null
                'printedAt' => $request->getPrintedAt() ? $request->getPrintedAt()->format('Y-m-d H:i:s') : null,
                'deletedAt' => $request->getDeletedAt() ? $request->getDeletedAt()->format('Y-m-d H:i:s') : null
            ];

            $data[] = $requestArray; //before ending the loop, save the data of the row into a multidimensional array
        }

        return $data; //Repo does not handle JSON, it only returns the data
    }
    public function listOne(int $id)  //lists a single request
    {
        $request = $this->find($id); //uses the find method with the requested id
        if (!$request) {
            return null;  //if no ID is found, return null
        }

        $requestArray = [  //create a php array from the request object
            'id' => $request->getId(),
            'header' => $request->getHeader(),
            'body' => $request->getBody(),
            'registeredAt' => $request->getRegisteredAt() ? $request->getRegisteredAt()->format('Y-m-d H:i:s') : null, //ternary operator to indicate that if it exists, then set the format, if it doesn't it's null
            'printedAt' => $request->getPrintedAt() ? $request->getPrintedAt()->format('Y-m-d H:i:s') : null,
            'deletedAt' => $request->getDeletedAt() ? $request->getDeletedAt()->format('Y-m-d H:i:s') : null
        ];
        return $requestArray; //return the php array
    }
    public function create($data)
    {
        $request = new RequestEntity(); //create a new empty request object

        $request->setHeader($data['header'] ?? NULL); //the request header can be null if not given
        $request->setBody($data['body'] ?? ""); //body must be empty if not given
        $request->setRegisteredAt(new \DateTimeImmutable());
        //$request->setPrintedAt(NULL); not necessary, NULL by default
        //$request->setDeletedAt(NULL); not necessary, NULL by default

        $this->getEntityManager()->persist($request); //prepares the object to add to DB
        $this->getEntityManager()->flush(); //adds the object to the DB

        return $this->listOne($request->getId()); //returns the request so the controller gets the ID
    }

    public function update($data, $content) //updates a single request, not replacing previous
    {
        $content->setHeader($data['header'] ?? NULL); //the request header can be null if not given
        $content->setBody($data['body'] ?? ""); //body must be empty if not given
        $content->setUpdatedAt(new \DateTimeImmutable()); //sets update time

        $this->getEntityManager()->persist($content); //prepares the object to add to DB
        $this->getEntityManager()->flush(); //adds the object to the DB
    }

    public function deleteOne($data) //deletes one request
    {
        $request = $this->find($data); //searches for the request
        if (!$request) { //if the request doesn't exist, return null
            return null;
        }
        if ($request->getDeletedAt()) {
            return null;
        }
        $request->setDeletedAt(new \DateTimeImmutable()); //if the request is found, then set its date to current datetime

        $this->getEntityManager()->persist($request); //prepares the object to add to DB
        $this->getEntityManager()->flush(); //adds the object to the DB

        return $request; //returns the object deleted
    }
}
