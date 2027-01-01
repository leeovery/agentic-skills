<?php

declare(strict_types=1);

use Rector\CodeQuality\Rector\Class_\InlineConstructorDefaultToPropertyRector;
use Rector\CodingStyle\Rector\ArrowFunction\ArrowFunctionDelegatingCallToFirstClassCallableRector;
use Rector\Config\RectorConfig;
use Rector\DeadCode\Rector\Assign\RemoveDoubleAssignRector;
use Rector\DeadCode\Rector\ClassMethod\RemoveEmptyClassMethodRector;
use Rector\DeadCode\Rector\ClassMethod\RemoveUnusedPublicMethodParameterRector;
use Rector\DeadCode\Rector\Property\RemoveDefaultValueFromAssignedPropertyRector;
use Rector\DeadCode\Rector\Property\RemoveUnusedPrivatePropertyRector;
use Rector\EarlyReturn\Rector\If_\ChangeIfElseValueAssignToEarlyReturnRector;
use Rector\EarlyReturn\Rector\If_\RemoveAlwaysElseRector;
use Rector\EarlyReturn\Rector\Return_\PreparedValueToEarlyReturnRector;
use Rector\Php70\Rector\MethodCall\ThisCallOnStaticMethodToStaticCallRector;
use Rector\Php74\Rector\Closure\ClosureToArrowFunctionRector;
use Rector\Php74\Rector\Property\RestoreDefaultNullToNullableTypePropertyRector;
use Rector\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector;
use Rector\Php81\Rector\FuncCall\NullToStrictStringFuncCallArgRector;
use Rector\Php85\Rector\Property\AddOverrideAttributeToOverriddenPropertiesRector;
use Rector\TypeDeclaration\Rector\ArrowFunction\AddArrowFunctionReturnTypeRector;
use RectorLaravel\Rector\ClassMethod\MakeModelAttributesAndScopesProtectedRector;
use RectorLaravel\Rector\Coalesce\ApplyDefaultInsteadOfNullCoalesceRector;
use RectorLaravel\Rector\Expr\SubStrToStartsWithOrEndsWithStaticMethodCallRector\SubStrToStartsWithOrEndsWithStaticMethodCallRector;
use RectorLaravel\Rector\FuncCall\DispatchNonShouldQueueToDispatchSyncRector;
use RectorLaravel\Rector\FuncCall\RemoveRedundantValueCallsRector;
use RectorLaravel\Rector\FuncCall\UnlinkFuncCallToFileFacadeDeleteRector;
use RectorLaravel\Rector\StaticCall\DispatchToHelperFunctionsRector;
use RectorLaravel\Set\LaravelSetList;

return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/app',
        __DIR__.'/config',
        __DIR__.'/tests',
    ])
    ->withPhpSets()
    ->withComposerBased(laravel: true)
    ->withSets([
        LaravelSetList::LARAVEL_CODE_QUALITY,
        LaravelSetList::LARAVEL_ARRAY_STR_FUNCTION_TO_STATIC_CALL,
        LaravelSetList::LARAVEL_FACADE_ALIASES_TO_FULL_NAMES,
    ])
    ->withRules([
        ChangeIfElseValueAssignToEarlyReturnRector::class,
        InlineConstructorDefaultToPropertyRector::class,
        PreparedValueToEarlyReturnRector::class,
        RemoveAlwaysElseRector::class,
    ])
    ->withSkip([
        // Left out for how the code reads.
        AddOverrideAttributeToOverriddenPropertiesRector::class,
        ClosureToArrowFunctionRector::class,
        DispatchToHelperFunctionsRector::class,
        MakeModelAttributesAndScopesProtectedRector::class,
        NullToStrictStringFuncCallArgRector::class,
        ThisCallOnStaticMethodToStaticCallRector::class,

        // The rest change what the code does.

        // A job queued before a property existed is read back without it, and has only the property's own default.
        ClassPropertyAssignToConstructorPromotionRector::class,
        RemoveDefaultValueFromAssignedPropertyRector::class,
        // Not set yet fails at once, where null carries on.
        RestoreDefaultNullToNullableTypePropertyRector::class,
        // What's read by name or by reflection, as an aggregate's state can be, looks unused.
        RemoveUnusedPrivatePropertyRector::class,
        // A job may only have to run, and its empty handle() is what runs.
        RemoveEmptyClassMethodRector::class,
        // A policy's unused ?User is what lets a guest in.
        RemoveUnusedPublicMethodParameterRector::class,
        // The first value may be read while the second is worked out.
        RemoveDoubleAssignRector::class,
        // Runs a closure meant for the queue at once.
        DispatchNonShouldQueueToDispatchSyncRector::class,
        // substr($key, -8) === $typed wants all eight characters, and Str::endsWith() takes the last one alone.
        SubStrToStartsWithOrEndsWithStaticMethodCallRector::class,
        // ?? covers a null that's there, and a default argument doesn't.
        ApplyDefaultInsteadOfNullCoalesceRector::class,
        // unlink() throws where it can't delete, and File::delete() returns false.
        UnlinkFuncCallToFileFacadeDeleteRector::class,
        // Stops at value(...), with the rest of the file unread: see known-issues.md.
        RemoveRedundantValueCallsRector::class,
        // In a dataset, Pest can't use a closure made from a function as it does any other, and the test fails.
        ArrowFunctionDelegatingCallToFirstClassCallableRector::class => [__DIR__.'/tests'],
        // Gives expect() a type it doesn't return.
        AddArrowFunctionReturnTypeRector::class => [__DIR__.'/tests'],
    ])
    ->withImportNames()
    ->withPreparedSets(deadCode: true)
    ->withTypeCoverageLevel(4);
