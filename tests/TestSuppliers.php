<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\SuppliersController;
use App\Repository\SuppliersRepository;
use App\Service\SuppliersService;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class TestSuppliers extends TestCase
{
    private $suppliersController;
    private $suppliersRepository;
    private $suppliersService;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->suppliersRepository = $this->createMock(SuppliersRepository::class);
        $this->suppliersService = $this->createMock(SuppliersService::class);
        $this->suppliersController = new SuppliersController($this->suppliersRepository, $this->suppliersService);
    }

    public function testGetSuppliers()
    {
        $expectedResponse = ['suppliers' => ['supplier1', 'supplier2']];
        $this->suppliersRepository->expects($this->once())
            ->method('getAllSuppliers')
            ->willReturn($expectedResponse);
        $response = $this->suppliersController->getSuppliers();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testPostSupplier()
    {
        $supplierData = ['name' => 'Supplier 1', 'email' => 'supplier1@example.com'];
        $expectedResponse = ['message' => 'Supplier created successfully'];
        $this->suppliersService->expects($this->once())
            ->method('createSupplier')
            ->with($supplierData)
            ->willReturn($expectedResponse);
        $response = $this->suppliersController->postSupplier($supplierData);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testPutSupplier()
    {
        $supplierId = 1;
        $supplierData = ['name' => 'Supplier 1', 'email' => 'supplier1@example.com'];
        $expectedResponse = ['message' => 'Supplier updated successfully'];
        $this->suppliersService->expects($this->once())
            ->method('updateSupplier')
            ->with($supplierId, $supplierData)
            ->willReturn($expectedResponse);
        $response = $this->suppliersController->putSupplier($supplierId, $supplierData);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteSupplier()
    {
        $supplierId = 1;
        $expectedResponse = ['message' => 'Supplier deleted successfully'];
        $this->suppliersService->expects($this->once())
            ->method('deleteSupplier')
            ->with($supplierId)
            ->willReturn($expectedResponse);
        $response = $this->suppliersController->deleteSupplier($supplierId);
        $this->assertEquals($expectedResponse, $response);
    }
}



// App\Controller\SuppliersController.php

namespace App\Controller;

use App\Repository\SuppliersRepository;
use App\Service\SuppliersService;

class SuppliersController
{
    private $suppliersRepository;
    private $suppliersService;

    public function __construct(SuppliersRepository $suppliersRepository, SuppliersService $suppliersService)
    {
        $this->suppliersRepository = $suppliersRepository;
        $this->suppliersService = $suppliersService;
    }

    public function getSuppliers()
    {
        return $this->suppliersRepository->getAllSuppliers();
    }

    public function postSupplier(array $supplierData)
    {
        return $this->suppliersService->createSupplier($supplierData);
    }

    public function putSupplier(int $supplierId, array $supplierData)
    {
        return $this->suppliersService->updateSupplier($supplierId, $supplierData);
    }

    public function deleteSupplier(int $supplierId)
    {
        return $this->suppliersService->deleteSupplier($supplierId);
    }
}

// App\Repository\SuppliersRepository.php

namespace App\Repository;

class SuppliersRepository
{
    public function getAllSuppliers()
    {
        // Return an array of suppliers
        return ['supplier1', 'supplier2'];
    }
}

// App\Service\SuppliersService.php

namespace App\Service;

class SuppliersService
{
    public function createSupplier(array $supplierData)
    {
        // Create a new supplier
        return ['message' => 'Supplier created successfully'];
    }

    public function updateSupplier(int $supplierId, array $supplierData)
    {
        // Update an existing supplier
        return ['message' => 'Supplier updated successfully'];
    }

    public function deleteSupplier(int $supplierId)
    {
        // Delete a supplier
        return ['message' => 'Supplier deleted successfully'];
    }
}