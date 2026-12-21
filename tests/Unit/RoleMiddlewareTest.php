<?php
namespace Tests\Unit;

use App\Http\Middleware\RoleMiddleware;
use Illuminate\Http\{Request, Response};
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

/** The middleware is tested in isolation, with a fake user object (no database). */
class RoleMiddlewareTest extends TestCase
{
    private function callMiddleware(?string $role, string ...$allowed): Response
    {
        $request = Request::create('/anything');
        $request->setUserResolver(fn () => $role === null ? null : (object) ['role' => $role]);

        return (new RoleMiddleware)->handle($request, fn () => new Response('passed'), ...$allowed);
    }

    public function test_allows_the_matching_role(): void
    {
        $this->assertSame('passed', $this->callMiddleware('student', 'student')->getContent());
    }

    public function test_allows_any_role_in_the_list(): void
    {
        $this->assertSame('passed', $this->callMiddleware('coordinator', 'student', 'coordinator')->getContent());
    }

    public function test_blocks_a_different_role_with_403(): void
    {
        try {
            $this->callMiddleware('student', 'coordinator');
            $this->fail('Expected a 403 HttpException.');
        } catch (HttpException $e) {
            $this->assertSame(403, $e->getStatusCode());
        }
    }

    public function test_blocks_a_guest_with_403(): void
    {
        try {
            $this->callMiddleware(null, 'student');
            $this->fail('Expected a 403 HttpException.');
        } catch (HttpException $e) {
            $this->assertSame(403, $e->getStatusCode());
        }
    }
}
