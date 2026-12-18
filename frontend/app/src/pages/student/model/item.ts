export interface PortfolioItemProps {
  title: string;
  description?: string | null;
  achievement?: boolean;
  result?: string | null;
}

export interface WorkItemProps {
  position: string;
  company: string;
  dates: string;
}
