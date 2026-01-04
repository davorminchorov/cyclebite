'use client'

import { useState, useCallback } from 'react'

import { Card } from '@/components/ui/Card'

import { useMealPeriods } from '../hooks/useMealPeriods'
import type { CycleMenuFormData } from '../schemas'
import type { MealPeriod, CycleMenu } from '../types'

import { MenuWizardStep1 } from './MenuWizardStep1'
import { MenuWizardStep2 } from './MenuWizardStep2'
import { MenuWizardStep3 } from './MenuWizardStep3'
import { MenuWizardStep4 } from './MenuWizardStep4'
import { StepIndicator } from './StepIndicator'

export interface MenuBuilderProps {
  existingMenu?: CycleMenu
  onComplete: (data: MenuBuilderData) => Promise<void>
  isLoading?: boolean
}

export interface MenuBuilderData {
  basicInfo: CycleMenuFormData
  selectedMealPeriodIds: string[]
  dayAssignments: DayAssignment[]
}

export interface DayAssignment {
  dayNumber: number
  items: DayAssignmentItem[]
}

export interface DayAssignmentItem {
  mealPeriodId: string
  recipeId: string
  sortOrder: number
}

const steps = [
  { id: 1, name: 'Basic Info', description: 'Menu name and duration' },
  { id: 2, name: 'Meal Periods', description: 'Select meal periods' },
  { id: 3, name: 'Assign Recipes', description: 'Build your menu' },
  { id: 4, name: 'Review', description: 'Review and create' },
]

export function MenuBuilder({ existingMenu, onComplete, isLoading }: MenuBuilderProps) {
  const [currentStep, setCurrentStep] = useState(1)
  const [basicInfo, setBasicInfo] = useState<CycleMenuFormData>(() => {
    if (existingMenu) {
      return {
        name: existingMenu.attributes.name,
        description: existingMenu.attributes.description,
        cycleLengthDays: existingMenu.attributes.cycleLengthDays,
        startsOn: existingMenu.attributes.startsOn,
      }
    }
    return {
      name: '',
      description: null,
      cycleLengthDays: 7,
      startsOn: null,
    }
  })
  const [selectedMealPeriodIds, setSelectedMealPeriodIds] = useState<string[]>([])
  const [dayAssignments, setDayAssignments] = useState<DayAssignment[]>([])

  const { data: mealPeriodsData } = useMealPeriods()
  const mealPeriods = (mealPeriodsData?.data ?? []) as MealPeriod[]

  const handleStep1Complete = useCallback((data: CycleMenuFormData) => {
    setBasicInfo(data)
    // Initialize day assignments if cycle length changed
    setDayAssignments((prev) => {
      if (prev.length !== data.cycleLengthDays) {
        return Array.from({ length: data.cycleLengthDays }, (_, i) => ({
          dayNumber: i + 1,
          items: [],
        }))
      }
      return prev
    })
    setCurrentStep(2)
  }, [])

  const handleStep2Complete = useCallback((mealPeriodIds: string[]) => {
    setSelectedMealPeriodIds(mealPeriodIds)
    setCurrentStep(3)
  }, [])

  const handleStep3Complete = useCallback((assignments: DayAssignment[]) => {
    setDayAssignments(assignments)
    setCurrentStep(4)
  }, [])

  const handleComplete = useCallback(async () => {
    await onComplete({
      basicInfo,
      selectedMealPeriodIds,
      dayAssignments,
    })
  }, [basicInfo, selectedMealPeriodIds, dayAssignments, onComplete])

  const handleBack = useCallback(() => {
    setCurrentStep((prev) => Math.max(1, prev - 1))
  }, [])

  const selectedMealPeriods = mealPeriods.filter((mp) =>
    selectedMealPeriodIds.includes(mp.id)
  )

  return (
    <div className="space-y-8">
      <StepIndicator steps={steps} currentStep={currentStep} />

      <Card padding="lg">
        {currentStep === 1 && (
          <MenuWizardStep1
            initialData={basicInfo}
            onComplete={handleStep1Complete}
          />
        )}

        {currentStep === 2 && (
          <MenuWizardStep2
            mealPeriods={mealPeriods}
            selectedIds={selectedMealPeriodIds}
            onComplete={handleStep2Complete}
            onBack={handleBack}
          />
        )}

        {currentStep === 3 && (
          <MenuWizardStep3
            cycleLengthDays={basicInfo.cycleLengthDays}
            mealPeriods={selectedMealPeriods}
            assignments={dayAssignments}
            onComplete={handleStep3Complete}
            onBack={handleBack}
          />
        )}

        {currentStep === 4 && (
          <MenuWizardStep4
            basicInfo={basicInfo}
            mealPeriods={selectedMealPeriods}
            dayAssignments={dayAssignments}
            onComplete={handleComplete}
            onBack={handleBack}
            isLoading={isLoading}
          />
        )}
      </Card>
    </div>
  )
}
