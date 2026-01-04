'use client'

import { useRouter } from 'next/navigation'
import { useState } from 'react'

import { Logo } from '@/components/marketing/Logo'

import {
  useSaveTenantInfo,
  useSaveMealPeriods,
  useCreateCategory,
  useCreateRecipe,
  useCreateMenu,
  useSendInvites,
  useCompleteOnboarding,
} from '../hooks/useOnboarding'
import type {
  OnboardingStep,
  OnboardingState,
  TenantInfo,
  MealPeriod,
  CategoryInfo,
  RecipeInfo,
  MenuInfo,
  TeamInvite,
} from '../types'

import { CategoryStep } from './CategoryStep'
import { MealPeriodsStep } from './MealPeriodsStep'
import { MenuStep } from './MenuStep'
import { OnboardingComplete } from './OnboardingComplete'
import { RecipeStep } from './RecipeStep'
import { StepIndicator } from './StepIndicator'
import { TeamStep } from './TeamStep'
import { TenantInfoStep } from './TenantInfoStep'

const initialState: OnboardingState = {
  currentStep: 'tenant',
  completedSteps: [],
  tenant: null,
  mealPeriods: [],
  category: null,
  recipe: null,
  menu: null,
  teamInvites: [],
}

const stepOrder: OnboardingStep[] = ['tenant', 'meal-periods', 'category', 'recipe', 'menu', 'team', 'complete']

export function OnboardingWizard() {
  const router = useRouter()
  const [state, setState] = useState<OnboardingState>(initialState)
  const [error, setError] = useState<string | null>(null)

  const saveTenantMutation = useSaveTenantInfo()
  const saveMealPeriodsMutation = useSaveMealPeriods()
  const createCategoryMutation = useCreateCategory()
  const createRecipeMutation = useCreateRecipe()
  const createMenuMutation = useCreateMenu()
  const sendInvitesMutation = useSendInvites()
  const completeOnboardingMutation = useCompleteOnboarding()

  const goToNextStep = () => {
    const currentIndex = stepOrder.indexOf(state.currentStep)
    if (currentIndex < stepOrder.length - 1) {
      setState((prev) => ({
        ...prev,
        currentStep: stepOrder[currentIndex + 1],
        completedSteps: [...prev.completedSteps, prev.currentStep],
      }))
    }
  }

  const goToPreviousStep = () => {
    const currentIndex = stepOrder.indexOf(state.currentStep)
    if (currentIndex > 0) {
      setState((prev) => ({
        ...prev,
        currentStep: stepOrder[currentIndex - 1],
      }))
    }
  }

  const handleTenantSubmit = async (data: TenantInfo) => {
    setError(null)
    try {
      await saveTenantMutation.mutateAsync(data)
      setState((prev) => ({ ...prev, tenant: data }))
      goToNextStep()
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Failed to save business info')
    }
  }

  const handleMealPeriodsSubmit = async (periods: MealPeriod[]) => {
    setError(null)
    try {
      const saved = await saveMealPeriodsMutation.mutateAsync(periods)
      setState((prev) => ({ ...prev, mealPeriods: saved }))
      goToNextStep()
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Failed to save meal periods')
    }
  }

  const handleCategorySubmit = async (data: Omit<CategoryInfo, 'id'>) => {
    setError(null)
    try {
      const category = await createCategoryMutation.mutateAsync(data)
      setState((prev) => ({ ...prev, category }))
      goToNextStep()
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Failed to create category')
    }
  }

  const handleRecipeSubmit = async (data: Omit<RecipeInfo, 'id'>) => {
    setError(null)
    try {
      const recipe = await createRecipeMutation.mutateAsync(data)
      setState((prev) => ({ ...prev, recipe }))
      goToNextStep()
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Failed to create recipe')
    }
  }

  const handleMenuSubmit = async (data: Omit<MenuInfo, 'id'>) => {
    setError(null)
    try {
      const menu = await createMenuMutation.mutateAsync(data)
      setState((prev) => ({ ...prev, menu }))
      goToNextStep()
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Failed to create menu')
    }
  }

  const handleTeamSubmit = async (invites: TeamInvite[]) => {
    setError(null)
    try {
      await sendInvitesMutation.mutateAsync(invites)
      setState((prev) => ({ ...prev, teamInvites: invites }))
      await completeOnboardingMutation.mutateAsync()
      goToNextStep()
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Failed to complete onboarding')
    }
  }

  const handleSkipTeam = async () => {
    setError(null)
    try {
      await completeOnboardingMutation.mutateAsync()
      goToNextStep()
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Failed to complete onboarding')
    }
  }

  const handleGoToDashboard = () => {
    router.push('/dashboard')
  }

  const isLoading =
    saveTenantMutation.isPending ||
    saveMealPeriodsMutation.isPending ||
    createCategoryMutation.isPending ||
    createRecipeMutation.isPending ||
    createMenuMutation.isPending ||
    sendInvitesMutation.isPending ||
    completeOnboardingMutation.isPending

  return (
    <div className="min-h-screen bg-gray-50 dark:bg-gray-900">
      <div className="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
        {/* Header */}
        <div className="mb-8 text-center">
          <Logo className="mx-auto" showWordmark />
          <h1 className="mt-6 text-2xl font-bold text-gray-900 dark:text-white">
            {state.currentStep === 'complete'
              ? "You're all set!"
              : "Let's set up your account"}
          </h1>
          {state.currentStep !== 'complete' && (
            <p className="mt-2 text-sm text-gray-600 dark:text-gray-400">
              Complete these steps to start using CycleBite
            </p>
          )}
        </div>

        {/* Step Indicator */}
        {state.currentStep !== 'complete' && (
          <StepIndicator currentStep={state.currentStep} completedSteps={state.completedSteps} />
        )}

        {/* Error Message */}
        {error && (
          <div className="mb-6 rounded-md bg-error-light p-4 text-error-dark dark:bg-error-dark/20 dark:text-error-light">
            {error}
          </div>
        )}

        {/* Step Content */}
        <div className="mt-16 rounded-lg bg-white p-6 shadow dark:bg-gray-800 sm:p-8">
          {state.currentStep === 'tenant' && (
            <TenantInfoStep onSubmit={handleTenantSubmit} isLoading={isLoading} />
          )}

          {state.currentStep === 'meal-periods' && (
            <MealPeriodsStep
              onSubmit={handleMealPeriodsSubmit}
              onBack={goToPreviousStep}
              isLoading={isLoading}
            />
          )}

          {state.currentStep === 'category' && (
            <CategoryStep
              onSubmit={handleCategorySubmit}
              onBack={goToPreviousStep}
              isLoading={isLoading}
            />
          )}

          {state.currentStep === 'recipe' && state.category && (
            <RecipeStep
              categoryId={state.category.id!}
              categoryName={state.category.name}
              onSubmit={handleRecipeSubmit}
              onBack={goToPreviousStep}
              isLoading={isLoading}
            />
          )}

          {state.currentStep === 'menu' && (
            <MenuStep
              onSubmit={handleMenuSubmit}
              onBack={goToPreviousStep}
              isLoading={isLoading}
            />
          )}

          {state.currentStep === 'team' && (
            <TeamStep
              onSubmit={handleTeamSubmit}
              onSkip={handleSkipTeam}
              onBack={goToPreviousStep}
              isLoading={isLoading}
            />
          )}

          {state.currentStep === 'complete' && (
            <OnboardingComplete onContinue={handleGoToDashboard} />
          )}
        </div>
      </div>
    </div>
  )
}
