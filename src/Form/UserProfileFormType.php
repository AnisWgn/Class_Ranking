<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

final class UserProfileFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, [
                'label' => 'E-mail',
                'attr' => ['autocomplete' => 'email', 'class' => 'pn-user-profile__input'],
                'label_attr' => ['class' => 'pn-user-profile__label'],
            ])
            ->add('firstName', TextType::class, [
                'label' => 'Prénom',
                'required' => false,
                'attr' => ['autocomplete' => 'given-name', 'class' => 'pn-user-profile__input', 'maxlength' => 255],
                'label_attr' => ['class' => 'pn-user-profile__label'],
            ])
            ->add('lastName', TextType::class, [
                'label' => 'Nom',
                'required' => false,
                'attr' => ['autocomplete' => 'family-name', 'class' => 'pn-user-profile__input', 'maxlength' => 255],
                'label_attr' => ['class' => 'pn-user-profile__label'],
            ])
            ->add('birthDate', DateType::class, [
                'label' => 'Date de naissance',
                'required' => false,
                'widget' => 'single_text',
                'html5' => true,
                'attr' => ['class' => 'pn-user-profile__input'],
                'label_attr' => ['class' => 'pn-user-profile__label'],
            ])
            ->add('gender', TextType::class, [
                'label' => 'Genre (libre)',
                'required' => false,
                'attr' => ['class' => 'pn-user-profile__input', 'maxlength' => 255],
                'label_attr' => ['class' => 'pn-user-profile__label'],
            ])
            ->add('bio', TextareaType::class, [
                'label' => 'Biographie',
                'required' => false,
                'attr' => ['rows' => 5, 'class' => 'pn-user-profile__textarea'],
                'label_attr' => ['class' => 'pn-user-profile__label'],
            ])
            ->add('profileImageFile', FileType::class, [
                'label' => 'Photo de profil',
                'mapped' => false,
                'required' => false,
                'attr' => ['class' => 'pn-user-profile__input', 'accept' => 'image/jpeg,image/png,image/webp,image/gif'],
                'label_attr' => ['class' => 'pn-user-profile__label'],
                'constraints' => [
                    new File(
                        maxSize: '2M',
                        mimeTypes: ['image/jpeg', 'image/png', 'image/webp', 'image/gif'],
                        mimeTypesMessage: 'Utilise une image JPEG, PNG, WebP ou GIF (max. 2 Mo).',
                    ),
                ],
            ])
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'mapped' => false,
                'required' => false,
                'first_options' => [
                    'label' => 'Nouveau mot de passe (optionnel)',
                    'attr' => [
                        'autocomplete' => 'new-password',
                        'class' => 'pn-user-profile__input',
                    ],
                    'label_attr' => ['class' => 'pn-user-profile__label'],
                ],
                'second_options' => [
                    'label' => 'Confirmer le mot de passe',
                    'attr' => [
                        'autocomplete' => 'new-password',
                        'class' => 'pn-user-profile__input',
                    ],
                    'label_attr' => ['class' => 'pn-user-profile__label'],
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
            'csrf_token_id' => 'user_profile_edit',
        ]);
    }
}
