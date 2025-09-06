import React from 'react'
import { DownloadIcon } from '@/components/Icons'
import Button from '@/components/ui/button'

type Props = {
  className?: string;
}

const DownloadButton = ({ className }: Props) => {
  return (
    <Button variant="secondary" size="icon" className={className}>
      <DownloadIcon className="size-6 text-primary" />
    </Button>
  )
}

export default DownloadButton