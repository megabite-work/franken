import { PencilIcon } from '@/components/Icons'
import Button from '@/components/ui/button'
import React from 'react'

const EditButton = () => {
  return (
    <Button variant="secondary" size="icon" className='w-8 h-8'>
        <PencilIcon className='size-4 text-primary' />
    </Button>
  )
}

export default EditButton