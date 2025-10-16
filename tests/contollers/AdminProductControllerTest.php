<?php
namespace Tests\Controllers;

use PHPUnit\Framework\TestCase;
use App\Controllers\AdminProductController;
use App\Models\Product;
use App\Models\Category;
use App\Core\Utility;

class AdminProductControllerTest extends TestCase
{
    /**
     * @var \PHPUnit\Framework\MockObject\MockObject|AdminProductController
     */
    protected $controller;
    protected $productMock;
    protected $categoryMock;

    protected function setUp(): void
    {
        $this->productMock = $this->getMockBuilder(Product::class)
            ->onlyMethods(['paginate', 'create', 'find', 'update', 'delete'])
            ->getMock();
        $this->categoryMock = $this->getMockBuilder(Category::class)
            ->onlyMethods(['all'])
            ->getMock();
        $this->controller = $this->getMockBuilder(AdminProductController::class)
            ->setConstructorArgs([$this->productMock, $this->categoryMock])
            ->onlyMethods(['requireRole', 'render', 'redirect', 'url'])
            ->getMock();
        $this->controller->expects($this->any())
            ->method('requireRole')
            ->willReturn(true);
        $this->controller->expects($this->any())
            ->method('url')
            ->willReturn('/admin');
        // Fix: set protected config property using reflection
        $ref = new \ReflectionClass($this->controller);
        $prop = $ref->getProperty('config');
        $prop->setAccessible(true);
        $prop->setValue($this->controller, []);
    }

    public function testIndexRendersProductsList()
    {
        $_GET['q'] = '';
        $_GET['page'] = 1;
        $mockProducts = ['data' => [['id' => 1, 'name' => 'Test', 'price' => 10]], 'total' => 1];
        $this->productMock->expects($this->once())
            ->method('paginate')
            ->with('', 5, 0)
            ->willReturn($mockProducts);
        $this->controller->expects($this->once())
            ->method('render')
            ->with(
                'backend/admin/products/products',
                $this->callback(fn($params) => isset($params['products']) && $params['products'][0]['name'] === 'Test')
            );
        $this->controller->index();
    }

    public function testCreateRendersFormOnGet()
    {
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $this->categoryMock->expects($this->once())
            ->method('all')
            ->willReturn([['id' => 1, 'name' => 'Cat']]);
        $this->controller->expects($this->once())
            ->method('render')
            ->with('backend/admin/products/create', $this->arrayHasKey('categories'));
        $this->controller->create();
    }

    public function testCreateShowsErrorsOnInvalidPost()
    {
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_POST = ['name' => '', 'price' => '-5', 'quantity' => '-1', 'categorys_id' => 1];
        $_FILES = [];
        $this->categoryMock->expects($this->once())
            ->method('all')
            ->willReturn([['id' => 1, 'name' => 'Cat']]);
        $this->controller->expects($this->once())
            ->method('render')
            ->with(
                'backend/admin/products/create',
                $this->callback(fn($params) => isset($params['errors']) && count($params['errors']) > 0)
            );
        $this->controller->create();
    }

    public function testEditRendersFormOnGet()
    {
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $mockProduct = ['id' => 1, 'name' => 'Test', 'price' => 10, 'categorys_id' => 1];
        $this->productMock->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($mockProduct);
        $this->categoryMock->expects($this->once())
            ->method('all')
            ->willReturn([['id' => 1, 'name' => 'Cat']]);
        $this->controller->expects($this->once())
            ->method('render')
            ->with('backend/admin/products/create', $this->arrayHasKey('product'));
        $this->controller->edit(1);
    }

    public function testEditShowsErrorsOnInvalidPost()
    {
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $mockProduct = ['id' => 1, 'name' => 'Test', 'price' => 10, 'categorys_id' => 1];
        $_POST = ['name' => '', 'price' => '-5', 'quantity' => '-1', 'categorys_id' => 1];
        $_FILES = [];
        $this->productMock->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($mockProduct);
        $this->categoryMock->expects($this->once())
            ->method('all')
            ->willReturn([['id' => 1, 'name' => 'Cat']]);
        $this->controller->expects($this->once())
            ->method('render')
            ->with(
                'backend/admin/products/create',
                $this->callback(fn($params) => isset($params['errors']) && count($params['errors']) > 0)
            );
        $this->controller->edit(1);
    }

    public function testDeleteCallsModelAndRedirects()
    {
        $this->productMock->expects($this->once())
            ->method('delete')
            ->with(5)
            ->willReturn(true);
        $this->controller->expects($this->once())
            ->method('redirect')
            ->with($this->stringContains('admin'));
        $this->controller->delete(5);
    }

    public function testLogoutClearsSessionAndRedirects()
    {
        $_SESSION['role'] = 'admin';
        $this->controller->expects($this->once())
            ->method('redirect')
            ->with($this->stringContains('/admin'));
        $this->controller->logout();
        $this->assertArrayNotHasKey('role', $_SESSION);
    }
}
