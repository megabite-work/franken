import { DownloadIcon } from '@/components/Icons'
import Button from '@/components/ui/button'
import React from 'react'

const DownloadButton = () => {
  return (
    <Button variant="secondary" size="icon">
      <DownloadIcon className="size-6 text-primary" />
    </Button>
  )
}

export default DownloadButton