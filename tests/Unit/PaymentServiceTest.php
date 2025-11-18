<?php

namespace Tests\Unit;

use App\Models\Payment;
use App\Services\PaymentService;
use PHPUnit\Framework\TestCase;
use Mockery;
use Illuminate\Support\Facades\Log;

class PaymentServiceTest extends TestCase
{
    protected $paymentService;
    protected $mockPayment;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Mock the logger
        Log::shouldReceive('error');
        
        // Create a mock for the Payment model
        $this->mockPayment = Mockery::mock(Payment::class);
        
        // Create an instance of the service to test
        $this->paymentService = new PaymentService();
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /** @test */
    public function it_processes_payment_successfully()
    {
        // We'll run the test multiple times to account for the random success rate
        $successCount = 0;
        $totalAttempts = 1000;
        
        for ($i = 0; $i < $totalAttempts; $i++) {
            $result = $this->paymentService->processPayment([
                'amount' => 100.00,
                'currency' => 'USD',
                'description' => 'Test payment'
            ]);
            
            if ($result['success']) {
                $successCount++;
                $this->assertEquals('succeeded', $result['status']);
                $this->assertStringStartsWith('txn_', $result['transaction_id']);
                $this->assertEquals('Payment processed successfully', $result['message']);
            } else {
                $this->assertEquals('failed', $result['status']);
                $this->assertEquals('Payment processing failed', $result['message']);
            }
            
            $this->assertArrayHasKey('success', $result);
            $this->assertArrayHasKey('status', $result);
            $this->assertArrayHasKey('message', $result);
        }
        
        // Assert that success rate is approximately 80% (with some tolerance)
        $successRate = ($successCount / $totalAttempts) * 100;
        $this->assertGreaterThanOrEqual(75, $successRate);
        $this->assertLessThanOrEqual(85, $successRate);
    }

    /** @test */
    public function it_handles_payment_processing_errors()
    {
        // Mock the logger
        Log::shouldReceive('error')
            ->once()
            ->with('Payment processing error: Payment gateway timeout');
        
        // Create a mock of the PaymentService
        $paymentService = new class extends PaymentService {
            public function processPayment(array $paymentData): array
            {
                throw new \Exception('Payment gateway timeout');
            }
        };
        
        $result = $paymentService->processPayment([
            'amount' => 100.00,
            'currency' => 'USD',
            'description' => 'Test payment that will fail'
        ]);
        
        $this->assertFalse($result['success']);
        $this->assertEquals('error', $result['status']);
        $this->assertEquals('Error processing payment', $result['message']);
    }

    /** @test */
    public function it_processes_refund_successfully()
    {
        // We'll run the test multiple times to account for the random success rate
        $successCount = 0;
        $totalAttempts = 1000;
        
        for ($i = 0; $i < $totalAttempts; $i++) {
            $result = $this->paymentService->refundPayment($this->mockPayment);
            
            if ($result) {
                $successCount++;
            }
        }
        
        // Assert that success rate is approximately 90% (with some tolerance)
        $successRate = ($successCount / $totalAttempts) * 100;
        $this->assertGreaterThanOrEqual(85, $successRate);
        $this->assertLessThanOrEqual(95, $successRate);
    }

    /** @test */
    public function it_handles_refund_processing_errors()
    {
        // Mock the logger
        Log::shouldReceive('error')
            ->once()
            ->with('Refund processing error: Refund gateway timeout');
        
        // Create a mock of the PaymentService
        $paymentService = new class extends PaymentService {
            public function refundPayment($payment): bool
            {
                throw new \Exception('Refund gateway timeout');
            }
        };
        
        $result = $paymentService->refundPayment($this->mockPayment);
        $this->assertFalse($result);
    }
}