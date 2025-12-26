<?php
namespace Tests\Unit;

use Codeception\Test\Unit;
use Codeception\Util\Stub;

class ApplicationInterfaceTest extends Unit
{
    /**
     * @var \UnitTester
     */
    protected $tester;

    protected function _before()
    {
    }

    protected function _after()
    {
    }

    /**
     * 测试 ApplicationInterface 的 Mock (模拟) 行为
     * 
     * 场景：
     * 当我们在测试其他业务逻辑（比如 OrderService）时，需要依赖 ApplicationInterface，
     * 但不想发起真实的微信网络请求。我们可以 Mock 这个接口。
     */
    public function testMockApplicationInterface()
    {
        // TODO: 请将此处替换为你项目中 ApplicationInterface 的真实命名空间
        // 例如: \Riftfox\WeChatApplication\ApplicationInterface::class
        $interfaceClass = \Riftfox\WeChatApplication\ApplicationInterface::class;

        // 检查接口是否存在，避免测试直接报错（仅为了演示，实际项目中可移除此检查）
        if (!interface_exists($interfaceClass)) {
            $this->markTestSkipped("找不到接口 {$interfaceClass}，请在测试文件中修改为正确的命名空间。");
        }

        // 1. 创建接口的 Mock 对象
        // 假设接口定义了 getToken() 和 getAppId() 方法
        $mockApp = Stub::makeEmpty($interfaceClass, [
            'getToken' => function() {
                return 'mock_access_token_xyz';
            },
            'getAppId' => 'wx_mock_appid_123456'
        ]);

        // 2. 验证 Mock 对象是否符合预期
        // 这里的测试证明了：任何依赖 ApplicationInterface 的代码，都可以接收这个 mock 对象
        $this->assertEquals('mock_access_token_xyz', $mockApp->getToken());
        $this->assertEquals('wx_mock_appid_123456', $mockApp->getAppId());
        
        // 验证它确实是该接口的实例
        $this->assertInstanceOf($interfaceClass, $mockApp);
    }
}