<?php

namespace App\Repository;

use App\Entity\Task;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Task>
 */
class TaskRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Task::class);
    }

    //    /**
    //     * @return Task[] Returns an array of Task objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('t')
    //            ->andWhere('t.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('t.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Task
    //    {
    //        return $this->createQueryBuilder('t')
    //            ->andWhere('t.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }


    //Funcion para ordenar por ID, recibe parametro de orden, ASC por defecto
    public function findTasksOrderedById(string $order = 'ASC'): array
    {
        //Comprueba parametro, pasa a mayusculas por si acaso y comprueba, si está en el array asigna, si no está deja ASC
        $order = strtoupper($order);
        $order = in_array($order, ['ASC', 'DESC']) ? $order : 'ASC';
        //Respuesta ordenada
        return $this->createQueryBuilder('task')
            ->orderBy('task.id', $order)
            ->getQuery()
            ->getResult();
    }
}
