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

class SortsByGamificationTest extends TestCase
{
    #[Test]
    public function trending_and_votes_work_with_gamification(): void
    {
        $this->extension('fof-gamification', 'datlechin-more-discussions');

        $this->assertSame(200, $this->statusFor('-hotness'));
        $this->assertSame(200, $this->statusFor('-votes'));
    }

    #[Test]
    public function trending_and_votes_are_refused_without_gamification(): void
    {
        $this->extension('datlechin-more-discussions');

        $this->assertSame(400, $this->statusFor('-hotness'));
        $this->assertSame(400, $this->statusFor('-votes'));
    }

    private function statusFor(string $sort): int
    {
        return $this->send(
            $this->request('GET', '/api/discussions')->withQueryParams(['filter' => ['-id' => '1'], 'sort' => $sort])
        )->getStatusCode();
    }
}
