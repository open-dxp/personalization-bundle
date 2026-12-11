<?php

declare(strict_types=1);

namespace OpenDxp\Bundle\PersonalizationBundle\Tests\Feature\Targeting;

use OpenDxp\Bundle\PersonalizationBundle\Model\Tool\Targeting\Rule;
use stdClass;

it('unserializes no object from the stored conditions and actions of a rule', function () {
    $rule = new Rule();
    $rule->setName('Returning visitors');
    $rule->setConditions([
        [
            'type' => 'language',
            'value' => new stdClass(),
        ],
    ]);
    $rule->setActions([
        [
            'type' => 'codesnippet',
            'code' => new stdClass(),
        ],
    ]);
    $rule->save();

    $stored = Rule::getById($rule->getId());

    expect($stored->getConditions()[0]['value'])
        ->not->toBeInstanceOf(stdClass::class)
        ->and($stored->getActions()[0]['code'])
        ->not->toBeInstanceOf(stdClass::class);
});
