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

use Flarum\Testing\integration\TestCase;
use PHPUnit\Framework\Attributes\Test;

class SendsTheForumItsSettingsTest extends TestCase
{
    private const PREFIX = 'datlechin-more-discussions.';

    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('datlechin-more-discussions');
    }

    #[Test]
    public function a_new_forum_gets_the_defaults(): void
    {
        $this->assertSame('', $this->attribute('blockName'));
        $this->assertSame(5, $this->attribute('discussionLimit'));
        $this->assertSame('', $this->attribute('filterBy'));
        $this->assertFalse($this->attribute('isRelated'));
    }

    #[Test]
    public function settings_saved_in_the_admin_reach_the_forum(): void
    {
        $response = $this->send($this->request('POST', '/api/settings', [
            'authenticatedAs' => 1,
            'json' => [
                self::PREFIX.'block_name' => '<i class="fas fa-fire"></i> Hot',
                self::PREFIX.'discussion_limit' => '8',
                self::PREFIX.'filter_by' => '-commentCount',
                self::PREFIX.'is_related' => true,
            ],
        ]));

        $this->assertSame(204, $response->getStatusCode());

        $this->assertSame('<i class="fas fa-fire"></i> Hot', $this->attribute('blockName'));
        $this->assertSame(8, $this->attribute('discussionLimit'));
        $this->assertSame('-commentCount', $this->attribute('filterBy'));
        $this->assertTrue($this->attribute('isRelated'));
    }

    #[Test]
    public function settings_saved_by_the_previous_release_are_read(): void
    {
        $this->setting(self::PREFIX.'block_name', 'Read next');
        $this->setting(self::PREFIX.'discussion_limit', '10');
        $this->setting(self::PREFIX.'filter_by', '-hotness');
        $this->setting(self::PREFIX.'is_related', '1');

        $this->assertSame('Read next', $this->attribute('blockName'));
        $this->assertSame(10, $this->attribute('discussionLimit'));
        $this->assertSame('-hotness', $this->attribute('filterBy'));
        $this->assertTrue($this->attribute('isRelated'));
    }

    #[Test]
    public function an_empty_or_invalid_limit_falls_back_to_five(): void
    {
        foreach (['', '0', '-3', 'many'] as $value) {
            $this->setting(self::PREFIX.'discussion_limit', $value);

            $this->assertSame(5, $this->attribute('discussionLimit'), "Limit '$value'");
        }
    }

    private function attribute(string $name): mixed
    {
        $body = json_decode((string) $this->send($this->request('GET', '/api'))->getBody(), true);

        $attributes = is_array($body) && is_array($body['data']['attributes'] ?? null)
            ? $body['data']['attributes']
            : [];

        $key = self::PREFIX.$name;

        $this->assertArrayHasKey($key, $attributes, "$key is not in the forum payload");

        return $attributes[$key];
    }
}
