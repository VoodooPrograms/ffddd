<?php

namespace App\Tests\FeatureFlag\Domain;

use App\FeatureFlag\Domain\FeatureFlag;
use PHPUnit\Framework\TestCase;

class FeatureFlagTest extends TestCase
{
    public function itCanCreate(): void
    {
        $featureFlag = new FeatureFlag(

        );
    }
}