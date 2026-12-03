<?php

namespace App\Repository\Test;

use App\Entity\Test\Test;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Test>
 */
class TestRepository extends ServiceEntityRepository
{

    /**
     * @param ManagerRegistry $registry
     */
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Test::class);
    }


    /**
     * @param Test $test
     * @return Test
     */
    public function persist(Test $test): Test
    {
        $this->getEntityManager()->persist($test);

        return $test;
    }

    /**
     * @param Test $test
     * @param bool $isPersist
     * @return Test
     */
    public function save(Test $test, bool $isPersist = true): Test
    {
        if ($isPersist) {
            $this->persist($test);
        }

        $this->getEntityManager()->flush();

        return $test;
    }

}
