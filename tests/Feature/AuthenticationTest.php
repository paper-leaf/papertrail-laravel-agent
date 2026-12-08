<?php

namespace PaperLeaf\PaperTrailAgent\Tests\Feature;

use PaperLeaf\PaperTrailAgent\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class AuthenticationTest extends TestCase
{
    public static function endpoints(): array
    {
        return [['status'], ['overview'], ['dependencies']];
    }

    #[Test]
    #[DataProvider('endpoints')]
    public function it_rejects_requests_without_a_token(string $endpoint): void
    {
        $this->agentGet($endpoint, token: null)
            ->assertUnauthorized()
            ->assertExactJson(['message' => 'Unauthorized']);
    }

    #[Test]
    #[DataProvider('endpoints')]
    public function it_rejects_requests_with_the_wrong_token(string $endpoint): void
    {
        $this->agentGet($endpoint, token: 'wrong-token')->assertUnauthorized();
    }

    #[Test]
    #[DataProvider('endpoints')]
    public function it_accepts_requests_with_the_registered_token(string $endpoint): void
    {
        $this->agentGet($endpoint)->assertOk();
    }

    #[Test]
    public function it_rejects_everything_when_no_token_is_configured(): void
    {
        config()->set('papertrail-agent.connection.token', 'not-set');
        $this->agentGet('status', token: 'not-set')->assertUnauthorized();

        config()->set('papertrail-agent.connection.token', '');
        $this->agentGet('status', token: '')->assertUnauthorized();
    }

    #[Test]
    public function it_rate_limits_requests(): void
    {
        for ($i = 0; $i < 30; $i++) {
            $this->agentGet('status')->assertOk();
        }

        $this->agentGet('status')->assertTooManyRequests();
    }
}
