<?php

/*
 * This file is part of datlechin/flarum-more-discussions.
 *
 * Copyright (c) 2022 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\MoreDiscussions\Tests\integration;

use Carbon\Carbon;
use Flarum\Discussion\Discussion;
use Flarum\Post\Post;
use Flarum\Testing\integration\RetrievesAuthorizedUsers;
use Flarum\Testing\integration\TestCase;
use PHPUnit\Framework\Attributes\Test;

/**
 * The requests the forum sends to fill the list below a discussion.
 */
class ListsOtherDiscussionsTest extends TestCase
{
    use RetrievesAuthorizedUsers;

    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('datlechin-more-discussions');

        $this->prepareDatabase([
            'users' => [$this->normalUser()],
            Discussion::class => [
                $this->discussion(1, 'Seasoning a cast iron pan', 3, '2026-01-01'),
                $this->discussion(2, 'Cast iron pan rust', 1, '2026-01-02'),
                $this->discussion(3, 'Which oil smokes least', 5, '2026-01-03'),
                $this->discussion(4, 'Storing a cast iron pan', 2, '2026-01-04', ['is_private' => true]),
                $this->discussion(5, 'Cast iron pan for sale', 1, '2026-01-05', ['hidden_at' => Carbon::parse('2026-01-06')]),
            ],
            Post::class => [
                ['id' => 1, 'discussion_id' => 1, 'number' => 1, 'user_id' => 1, 'type' => 'comment', 'content' => '<t><p>Oil and heat.</p></t>', 'created_at' => '2026-01-01'],
                ['id' => 2, 'discussion_id' => 2, 'number' => 1, 'user_id' => 1, 'type' => 'comment', 'content' => '<t><p>Orange spots.</p></t>', 'created_at' => '2026-01-02'],
                ['id' => 3, 'discussion_id' => 3, 'number' => 1, 'user_id' => 1, 'type' => 'comment', 'content' => '<t><p>Avocado oil.</p></t>', 'created_at' => '2026-01-03'],
                ['id' => 4, 'discussion_id' => 4, 'number' => 1, 'user_id' => 1, 'type' => 'comment', 'content' => '<t><p>Dry it.</p></t>', 'created_at' => '2026-01-04'],
                ['id' => 5, 'discussion_id' => 5, 'number' => 1, 'user_id' => 1, 'type' => 'comment', 'content' => '<t><p>Cheap.</p></t>', 'created_at' => '2026-01-05'],
            ],
        ]);
    }

    #[Test]
    public function it_leaves_out_the_discussion_being_read(): void
    {
        $this->assertSame(['3', '2'], $this->list(['filter' => ['-id' => '1']]));
    }

    #[Test]
    public function it_stops_at_the_limit(): void
    {
        $this->assertSame(['3'], $this->list(['filter' => ['-id' => '1'], 'page' => ['limit' => 1]]));
    }

    #[Test]
    public function it_sorts_by_the_admin_choice(): void
    {
        $this->assertSame(['3', '2'], $this->list(['filter' => ['-id' => '1'], 'sort' => '-commentCount']));
        $this->assertSame(['3', '2'], $this->list(['filter' => ['-id' => '1'], 'sort' => '-createdAt']));
        $this->assertSame(['2', '3'], $this->list(['filter' => ['-id' => '1'], 'sort' => 'createdAt']));
    }

    #[Test]
    public function it_finds_related_discussions_by_title(): void
    {
        $this->assertSame(['2'], $this->list(['filter' => ['-id' => '1', 'q' => 'cast iron pan']]));
    }

    #[Test]
    public function it_only_lists_what_the_reader_can_see(): void
    {
        $this->assertSame(['3', '2'], $this->list(['filter' => ['-id' => '1']]));
        $this->assertSame(['3', '2'], $this->list(['filter' => ['-id' => '1']], 2));
        $this->assertSame(['5', '3', '2'], $this->list(['filter' => ['-id' => '1']], 1));
    }

    #[Test]
    public function it_lists_a_discussion_started_through_the_api(): void
    {
        $response = $this->send($this->request('POST', '/api/discussions', [
            'authenticatedAs' => 1,
            'json' => [
                'data' => [
                    'type' => 'discussions',
                    'attributes' => [
                        'title' => 'Cast iron pan on induction',
                        'content' => 'Does it work?',
                    ],
                ],
            ],
        ]));

        $this->assertSame(201, $response->getStatusCode());

        $body = json_decode((string) $response->getBody(), true);
        $id = is_array($body) && is_string($body['data']['id'] ?? null) ? $body['data']['id'] : '';

        $this->assertSame([$id, '2'], $this->list(['filter' => ['-id' => '1', 'q' => 'cast iron pan']]));
        $this->assertSame(['2', '1'], $this->list(['filter' => ['-id' => $id, 'q' => 'cast iron pan']]));
    }

    /**
     * @param array<string, mixed> $query
     * @return list<string>
     */
    private function list(array $query, ?int $actor = null): array
    {
        $response = $this->send(
            $this->request('GET', '/api/discussions', $actor ? ['authenticatedAs' => $actor] : [])->withQueryParams($query)
        );

        $this->assertSame(200, $response->getStatusCode(), (string) $response->getBody());

        $body = json_decode((string) $response->getBody(), true);
        $data = is_array($body) && is_array($body['data'] ?? null) ? $body['data'] : [];

        return array_values(array_map(fn ($item) => is_array($item) && is_string($item['id'] ?? null) ? $item['id'] : '', $data));
    }

    /**
     * @param array<string, mixed> $extra
     * @return array<string, mixed>
     */
    private function discussion(int $id, string $title, int $comments, string $date, array $extra = []): array
    {
        return [
            'id' => $id,
            'title' => $title,
            'user_id' => 1,
            'created_at' => $date,
            'last_posted_at' => $date,
            'comment_count' => $comments,
            'first_post_id' => $id,
            'last_post_id' => $id,
            'last_post_number' => 1,
            'is_private' => false,
            ...$extra,
        ];
    }
}
