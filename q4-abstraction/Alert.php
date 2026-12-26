<?php
declare(strict_types=1);
// Name: WORNAME CELESTINE AMI | ID: 22445216 | Q4

abstract class Alert
{
    public function __construct(
        protected string $target,
        protected string $body
    ) {}

    abstract public function getChannel(): string;
    abstract public function isValidTarget(): bool;
    abstract public function getCost(): float;

    final public function send(): string
    {
        if (!$this->isValidTarget()) {
            return sprintf('[%s] FAILED: Invalid target (%s)', $this->getChannel(), $this->target);
        }

        $shortBody = mb_strlen($this->body) > 32
            ? mb_substr($this->body, 0, 32) . '...'
            : $this->body;

        return sprintf(
            '[%s] Sent to %s: "%s" (Cost: GHS %.2f)',
            $this->getChannel(),
            $this->target,
            $shortBody,
            $this->getCost()
        );
    }

    public function getTarget(): string
    {
        return $this->target;
    }
}
