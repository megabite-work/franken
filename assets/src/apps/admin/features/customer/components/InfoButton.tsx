import React from 'react'
import Button from '@/components/ui/button'
import { InfoCircleIcon } from '@/components/Icons'

const InfoButton = () => {
  return (
    <Button variant="ghost" size="lg" className="bg-accent font-normal"><InfoCircleIcon className="size-5 text-primary" />Joriy paket: Standart (12/300)</Button>
  )
}

export default InfoButton