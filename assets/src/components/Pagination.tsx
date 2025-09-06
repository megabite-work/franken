import * as React from "react";
import {
  Pagination as PaginationRoot,
  PaginationContent,
  PaginationEllipsis,
  PaginationItem,
  PaginationLink,
  PaginationNext,
  PaginationPrevious,
} from "@/components/ui/pagination";
import { getPaginationRange } from "@/utils/pagination";
import { cn } from "@/lib/utils";
import { redirectWithParams } from "../apps/admin/utils/url";

type Pagination = {
  total: number;
  count: number;
  offset: number;
  items_per_page: number;
  total_pages: number;
  current_page: number;
  has_next_page: boolean;
  has_previous_page: boolean;
};

type Props = {
  pagination: Pagination;
  className?: string;
};

const Pagination = ({ pagination, className }: Props) => {
  if (!pagination || pagination.total_pages <= 1) return null;

  const pages = getPaginationRange(pagination);

  const onPageChange = (page: number) => {
    const params = {
      page,
    };

    redirectWithParams({ params });
  };

  return (
    <div className={cn("mt-7", className)}>
      <PaginationRoot>
        <PaginationContent>
          <PaginationItem>
            <PaginationPrevious
              title="Oldingi"
              size="sm"
              aria-disabled={!pagination.has_previous_page}
              className={cn("font-medium", {
                "opacity-50 cursor-not-allowed": !pagination.has_previous_page,
              })}
              onClick={() => {
                if (!pagination.has_previous_page) return;
                onPageChange(pagination.current_page - 1);
              }}
            />
          </PaginationItem>

          {pages.map((page, idx) =>
            page === "..." ? (
              <PaginationItem key={idx}>
                <PaginationEllipsis />
              </PaginationItem>
            ) : (
              <PaginationItem key={idx}>
                <PaginationLink
                  size="sm"
                  isActive={pagination.current_page === page}
                  onClick={() => onPageChange(page)}
                >
                  {page}
                </PaginationLink>
              </PaginationItem>
            )
          )}

          <PaginationItem>
            <PaginationNext
              title="Keyingi"
              size="sm"
              aria-disabled={!pagination.has_next_page}
              className={cn("font-medium", {
                "opacity-50 cursor-not-allowed": !pagination.has_next_page,
              })}
              onClick={() => {
                if (!pagination.has_next_page) return;
                onPageChange(pagination.current_page + 1);
              }}
            />
          </PaginationItem>
        </PaginationContent>
      </PaginationRoot>
    </div>
  );
};

export default Pagination;
