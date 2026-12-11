<?php

namespace Hengebytes\ResponseFilterBundle\Middleware;

use Hengebytes\ResponseFilterBundle\Handler\ResponseFilterHandler;
use Hengebytes\WebserviceCoreAsyncBundle\Callback\OnResponseReceivedCallback;
use Hengebytes\WebserviceCoreAsyncBundle\Middleware\ResponseModificationInterface;
use Hengebytes\WebserviceCoreAsyncBundle\Response\AsyncResponse;
use Hengebytes\WebserviceCoreAsyncBundle\Response\ParsedResponse;
use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;

// After ResponseParserResponseModifier (220) and LogResponseModifier (210), before StoreToCacheResponseModifier (-200)
#[AsTaggedItem(priority: 180)]
readonly class FilterResponseResponseModifier implements ResponseModificationInterface
{
    public function __construct(private ResponseFilterHandler $responseFilterHandler)
    {
    }

    public function modify(AsyncResponse $response): void
    {
        $response->addOnResponseReceivedCallback(new OnResponseReceivedCallback(
            function (ParsedResponse $parsedResponse) {
                if ($parsedResponse->exception || !$parsedResponse->response) {
                    return;
                }
                $this->responseFilterHandler->applyFiltersToResponse($parsedResponse);
            }
        ));
    }

    public function supports(AsyncResponse $response): bool
    {
        return !$response->isCached;
    }
}