<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class SanitizationTest extends TestCase
{
    public function testEscapesHtmlScriptTags(): void
    {
        $raw = '<script>alert("xss")</script>';
        $escaped = htmlspecialchars($raw, ENT_QUOTES, 'UTF-8');
        $this->assertSame('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', $escaped);
    }
}
