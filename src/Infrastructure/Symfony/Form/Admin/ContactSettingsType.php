<?php

declare(strict_types=1);

namespace AlexandreBulete\DddContactBundle\Infrastructure\Symfony\Form\Admin;

use AlexandreBulete\DddContactBundle\Infrastructure\Sylius\Resource\ContactSettingsResource;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ContactSettingsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('forwardTo', EmailType::class, [
            'section' => 'forward',
            'label' => 'contact.settings.forward_to',
            'help' => 'contact.settings.forward_to_help',
            'required' => false,
        ]);
        $builder->add('retentionMonths', ChoiceType::class, [
            'section' => 'retention',
            'label' => 'contact.settings.retention',
            'help' => 'contact.settings.retention_help',
            'required' => false,
            'placeholder' => 'contact.settings.retention_forever',
            'choices' => [
                'contact.settings.retention_6' => 6,
                'contact.settings.retention_12' => 12,
                'contact.settings.retention_24' => 24,
                'contact.settings.retention_36' => 36,
                'contact.settings.retention_60' => 60,
            ],
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ContactSettingsResource::class,
            'sections' => [
                'forward' => ['label' => 'contact.section.forward'],
                'retention' => ['label' => 'contact.section.retention'],
            ],
        ]);
    }
}
